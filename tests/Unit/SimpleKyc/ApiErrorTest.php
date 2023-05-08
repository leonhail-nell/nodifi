<?php

namespace Tests\Unit\SimpleKyc;

use App\Nodifi\SimpleKyc\Exceptions\LoginFailedException;
use App\Nodifi\SimpleKyc\Exceptions\SimpleKycClientException;
use App\Nodifi\SimpleKyc\SimpleKycError;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

/**
 * @group SimpleKyc
 */
class ApiErrorTest extends TestCase
{
    use HasPayloads;

    /**
     * @test
     *
     * @group SimpleKyc-Unit
     */
    public function it_can_parse_a_simple_client_error(): void
    {
        tap(SimpleKycClientException::fromResponse(
            $this->fixture('simplekyc-api-error-simple')
        ), function (SimpleKycClientException $exception) {
            $this->assertSame(SimpleKycError::CODE_BAD_REQUEST, $exception->getCode());
            $this->assertSame('Application not found', $exception->getMessage());
        });
    }

    /**
     * @test
     *
     * @group SimpleKyc-Unit
     */
    public function it_can_parse_a_simple_client_error_with_an_error_stack(): void
    {
        tap(SimpleKycClientException::fromResponse(
            $this->fixture('simplekyc-api-error-simple-error-stack')
        ), function (SimpleKycClientException $exception) {
            $this->assertSame(SimpleKycError::CODE_BAD_REQUEST, $exception->getCode());
            $this->assertSame('Invalid params: BN is not valid.', $exception->getMessage());
        });
    }

    /**
     * @test
     *
     * @group SimpleKyc-Unit
     */
    public function it_can_parse_a_detailed_client_error(): void
    {
        tap(SimpleKycClientException::fromResponse(
            $this->fixture('simplekyc-api-error-detailed-client-400')
        ), function (SimpleKycClientException $exception) {
            $this->assertSame(SimpleKycError::CODE_NOT_FOUND, $exception->getCode());
            $this->assertSame(
                'ERROR-400 [SK-400-4]: Invalid Format: The applicationId does not exist in the database. [Field: Unspecified]',
                $exception->getMessage()
            );
        });
    }

    /**
     * @test
     *
     * @group SimpleKyc-Unit
     *
     * @dataProvider errorCodeProvider
     */
    public function it_can_resolve_an_error_from_a_client_exception(string $code): void
    {
        $error = SimpleKycError::fromCode($code);

        $exceptionError = SimpleKycClientException::error($code);

        $this->assertSame((string) $error, $exceptionError);
    }

    /**
     * @test
     *
     * @group SimpleKyc-Unit
     *
     * @dataProvider errorCodeProvider
     */
    public function it_returns_the_known_error_messages(string $code): void
    {
        $error = SimpleKycError::fromCode($code);

        $this->assertIsString((string) $error);
        $this->assertSame($code, $error->code());
    }

    /**
     * @test
     *
     * @group SimpleKyc-Unit
     *
     * @dataProvider authorisationErrorProvider
     */
    public function it_handles_authorisation_errors(string $fixture): void
    {
        $this->expectException(LoginFailedException::class);
        $this->expectExceptionCode(SimpleKycError::CODE_UNAUTHORISED);

        SimpleKycClientException::fromResponse($this->fixture($fixture));
    }

    /**
     * @test
     *
     * @group SimpleKyc-Unit
     */
    public function it_accounts_for_unhandled_error_codes(): void
    {
        tap(SimpleKycClientException::fromResponse(
            $this->fixture('simplekyc-api-error-detailed-unknown-code')
        ), function (SimpleKycClientException $exception) {
            $this->assertSame('Unhandled error `SK-999-9`: Unhandled error code.', $exception->getMessage());
        });
    }

    /**
     * @test
     *
     * @group SimpleKyc-Unit
     */
    public function it_accounts_for_unhandled_error_codes_with_no_details(): void
    {
        tap(SimpleKycClientException::fromResponse(
            $this->fixture('simplekyc-api-error-detailed-unknown-code-no-details')
        ), function (SimpleKycClientException $exception) {
            $this->assertSame('Unhandled error `SK-999-9`: No additional details.', $exception->getMessage());
        });
    }

    /**
     * @test
     *
     * @group SimpleKyc-Unit
     */
    public function it_handles_exception_codes(): void
    {
        foreach (['response', 'statusCode'] as $key) {
            $error = [$key => SimpleKycError::CODE_UNAUTHORISED];

            $this->assertSame(SimpleKycError::CODE_UNAUTHORISED, SimpleKycClientException::code($error));
        }

        $error = ['errorId' => SimpleKycError::ERROR_UNAUTHORISED];

        $this->assertSame(SimpleKycError::CODE_UNAUTHORISED, SimpleKycClientException::code($error));
    }

    /**
     * @test
     *
     * @group SimpleKyc-Unit
     */
    public function it_handles_converting_error_identifiers(): void
    {
        foreach (['ERROR-400' => 400, 'ERROR-500' => 500] as $error => $code) {
            $this->assertSame($code, SimpleKycClientException::code(['errorId' => $error]));
        }
    }

    /**
     * @test
     *
     * @group SimpleKyc-Unit
     */
    public function it_handles_not_found_errors(): void
    {
        $this->assertTrue(
            SimpleKycError::isNotFound($this->fixture('simplekyc-api-error-detailed-not-found'))
        );
    }

    /**
     * @test
     *
     * @group SimpleKyc-Unit
     */
    public function it_handles_server_errors(): void
    {
        tap(SimpleKycClientException::serverError(
            $this->fixture('simplekyc-api-error-server')
        ), function (SimpleKycClientException $exception) {
            $this->assertSame('Service unavailable', $exception->getMessage());
            $this->assertSame(SimpleKycError::CODE_SERVER_ERROR, $exception->getCode());
        });
    }

    /**
     * @test
     *
     * @group SimpleKyc-Unit
     */
    public function it_handles_detailed_server_errors(): void
    {
        tap(SimpleKycClientException::serverError(
            $this->fixture('simplekyc-api-error-detailed-server')
        ), function (SimpleKycClientException $exception) {
            $this->assertSame('Internal Server Error', $exception->getMessage());
            $this->assertSame(SimpleKycError::CODE_SERVER_ERROR, $exception->getCode());
        });
    }

    /**
     * @test
     *
     * @group SimpleKyc-Unit
     */
    public function it_handles_errors_with_no_info(): void
    {
        tap(SimpleKycClientException::fromResponse(
            $this->fixture('simplekyc-api-error-no-info')
        ), function (SimpleKycClientException $exception) {
            $this->assertSame('Info not available', $exception->getMessage());
            $this->assertSame(SimpleKycError::CODE_BAD_REQUEST, $exception->getCode());
        });
    }

    public function authorisationErrorProvider(): array
    {
        return [
            ['simplekyc-api-error-unauthorised-username'],
            ['simplekyc-api-error-unauthorised-subscription-key'],
            ['simplekyc-api-error-unauthorised-token'],
        ];
    }

    public function errorCodeProvider(): array
    {
        return [
            ['SK-400-1'],
            ['SK-400-2'],
            ['SK-400-3'],
            ['SK-400-4'],
            ['SK-400-5'],
            ['SK-400-6'],
            ['SK-400-7'],
            ['SK-400-8'],
            ['SK-400-9'],
            ['SK-400-10'],
            ['SK-400-11'],
            ['SK-400-12'],
            ['SK-400-13'],
            ['SK-400-14'],
            ['SK-400-15'],
            ['SK-400-24'],
            ['SK-400-26'],
            ['SK-401-1'],
            ['SK-403-2'],
        ];
    }
}
