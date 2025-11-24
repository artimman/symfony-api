<?php

declare(strict_types=1);

namespace App\Controller\Api;

use App\Dto\Auth\LoginRequest;
use App\Dto\Auth\RefreshTokenRequest;
use App\Dto\Auth\RegisterRequest;
use App\Entity\User;
use App\Repository\RefreshTokenRepository;
use App\Trait\JsonResponseTrait;
use Doctrine\ORM\EntityManagerInterface;
use Gesdinet\JWTRefreshTokenBundle\Generator\RefreshTokenGeneratorInterface;
use Gesdinet\JWTRefreshTokenBundle\Model\RefreshTokenManagerInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\User\UserProviderInterface;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

#[OA\Tag(
    name: 'Auth',
    description: 'Operacje związane z uwierzytelnianiem (login, rejestracja, tokeny)'
)]
final class AuthController extends AbstractController
{
    use JsonResponseTrait;

    /**
     * @param UserProviderInterface<\Symfony\Component\Security\Core\User\UserInterface> $userProvider
     */
    public function __construct(
        private readonly RefreshTokenManagerInterface $refreshTokenManager,
        private readonly JWTTokenManagerInterface $jwtManager,
        private readonly UserProviderInterface $userProvider,
        private readonly RefreshTokenGeneratorInterface $refreshTokenGenerator,
        #[Autowire('%jwt_refresh_ttl%')] private int $jwtRefreshTtl,
    ) {
    }

    // - - -
    // LOGIN jest zdefinowana w security.yaml
    // - - -

    #[OA\Post(
        path: '/api/login',
        summary: 'Logowanie przy użyciu adresu e-mail i hasła',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/LoginRequest')
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Logowanie zakończone powodzeniem',
                content: new OA\JsonContent(ref: '#/components/schemas/LoginResponse')
            ),
            new OA\Response(response: 401, description: 'Nieprawidłowe dane logowania'),
        ]
    )]
    #[Route('/api/login', name: 'api_login_doc', methods: ['POST'])]
    public function loginDocumentationOnly(
        #[MapRequestPayload] LoginRequest $dto,
    ): Response {
        // This method is intentionally empty.
        // The real /api/login endpoint is defined in security.yaml.
        return new JsonResponse(['detail' => '[Fake route] Handled by firewall'], 200);
    }

    #[OA\Post(
        path: '/api/register',
        summary: 'Rejestracja nowego użytkownika',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/RegisterRequest')
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Użytkownik został zarejestrowany',
                content: new OA\JsonContent(ref: '#/components/schemas/RegisterResponse')
            ),
            new OA\Response(response: 409, description: 'E-mail jest już zajęty'),
        ]
    )]
    #[Route('/api/register', name: 'api_register', methods: ['POST'])]
    public function register(
        #[MapRequestPayload] RegisterRequest $dto,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $passwordHasher,
    ): JsonResponse {
        if ($em->getRepository(User::class)->findOneBy(['email' => $dto->email])) {
            return $this->jsonError('Użytkownik o podanym adresie e-mail już istnieje', [], 409);
        }

        $user = new User();
        $user->setEmail($dto->email);
        $user->setPassword($passwordHasher->hashPassword($user, $dto->password));
        $user->setRoles(['ROLE_USER']);

        $em->persist($user);
        $em->flush();

        return $this->jsonSuccess('Rejestracja zakończona pomyślnie');
    }

    #[OA\Post(
        path: '/api/logout',
        summary: 'Wylogowanie przy użyciu pojedynczego refresh tokena',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/LogoutRequest')
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Refresh token został unieważniony',
                content: new OA\JsonContent(ref: '#/components/schemas/LogoutResponse')
            ),
            new OA\Response(response: 400, description: 'Brak refresh tokena'),
        ]
    )]
    #[Route('/api/logout', name: 'api_logout', methods: ['POST'])]
    public function logout(
        #[MapRequestPayload] RefreshTokenRequest $dto,
    ): JsonResponse {
        $refreshToken = $this->refreshTokenManager->get($dto->refreshToken);

        if ($refreshToken) {
            $this->refreshTokenManager->delete($refreshToken);
        }

        return $this->jsonSuccess('Wylogowano - refresh token usunięty');
    }

    #[OA\Post(
        path: '/api/logout/all',
        summary: 'Wylogowanie ze wszystkich sesji (unieważnienie wszystkich tokenów)',
        tags: ['Auth'],
        security: [['Bearer' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Wszystkie refresh tokeny zostały usunięte',
                content: new OA\JsonContent(ref: '#/components/schemas/LogoutAllResponse')
            ),
            new OA\Response(response: 401, description: 'Brak autoryzacji'),
        ]
    )]
    #[Route('/api/logout/all', name: 'api_logout_all', methods: ['POST'])]
    public function logoutAll(
        #[CurrentUser] ?User $user,
        RefreshTokenRepository $refreshTokenRepository,
    ): JsonResponse {
        if (null === $user) {
            return $this->jsonError('Brak autoryzacji', ['Unauthorized'], 401);
        }

        $refreshTokenRepository->removeAllForUsername($user->getUserIdentifier());

        return $this->jsonSuccess('Wylogowano z wszystkich sesji');
    }

    #[OA\Get(
        path: '/api/me',
        summary: 'Pobiera dane aktualnie zalogowanego użytkownika',
        tags: ['Auth'],
        security: [['Bearer' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Dane użytkownika',
                content: new OA\JsonContent(ref: '#/components/schemas/MeResponse')
            ),
            new OA\Response(response: 401, description: 'Brak autoryzacji'),
        ]
    )]
    #[Route('/api/me', name: 'api_me', methods: ['GET'])]
    public function me(#[CurrentUser] ?User $user): JsonResponse
    {
        /** @var User|null $user */
        if (null === $user) {
            return $this->jsonError('Brak autoryzacji', ['Unauthorized'], 401);
        }

        return $this->json([
            'id' => $user->getId(),
            'email' => $user->getEmail(),
            'roles' => $user->getRoles(),
        ]);
    }

    #[OA\Post(
        path: '/api/token/refresh',
        summary: 'Odnawia token JWT na podstawie refresh tokena',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/RefreshTokenRequest')
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Nowy JWT oraz refresh token',
                content: new OA\JsonContent(ref: '#/components/schemas/RefreshTokenResponse')
            ),
            new OA\Response(response: 400, description: 'Brak refresh tokena'),
            new OA\Response(response: 401, description: 'Refresh token nieprawidłowy lub wygasł'),
        ]
    )]
    #[Route('/api/token/refresh', name: 'api_refresh_token', methods: ['POST'])]
    public function refresh(
        #[MapRequestPayload] RefreshTokenRequest $dto,
    ): JsonResponse {
        $refreshToken = $this->refreshTokenManager->get($dto->refreshToken);

        if (!$refreshToken || !$refreshToken->isValid()) {
            return $this->jsonError('Nieprawidłowy refresh token', [], 401);
        }

        /** @var string $username */
        $username = $refreshToken->getUsername();
        $user = $this->userProvider->loadUserByIdentifier($username);

        $jwt = $this->jwtManager->create($user);

        $this->refreshTokenManager->delete($refreshToken);

        $newRefresh = $this->refreshTokenGenerator->createForUserWithTtl($user, $this->jwtRefreshTtl);

        $this->refreshTokenManager->save($newRefresh);

        return $this->jsonSuccess('Token odnowiony', [
            'token' => $jwt,
            'refresh_token' => $newRefresh->getRefreshToken(),
        ]);
    }
}
