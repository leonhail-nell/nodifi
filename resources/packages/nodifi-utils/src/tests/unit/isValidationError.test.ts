import { AxiosError, AxiosResponse, InternalAxiosRequestConfig } from 'axios';
import { describe, expect, it } from 'vitest';
import { isValidationError } from '../../isValidationError';

type ValidationErrorResponse = { errors: Record<string, string[]>; message: string };

const mockResponse: AxiosResponse<ValidationErrorResponse> = {
  data: {
    message: 'The provided data failed validation.',
    errors: {
      fieldError: [],
    },
  },
  status: 422,
  statusText: 'Unprocessable Entity',
  headers: {},
  config: {} as InternalAxiosRequestConfig,
  request: {},
};

const mockAxiosError422 = new AxiosError<ValidationErrorResponse>(
  'Request failed with status code 422',
  'ERR_BAD_REQUEST',
  {} as InternalAxiosRequestConfig,
  {},
  mockResponse
);

describe('isValidationError', () => {
  it('should return true for a valid validation error response', () => {
    expect(isValidationError(mockAxiosError422)).toBe(true);
  });

  it('should return false for null', () => {
    expect(isValidationError(null)).toBe(false);
  });

  it('should return false for undefined', () => {
    expect(isValidationError(undefined)).toBe(false);
  });

  it('should return false when response is undefined', () => {
    const error = new AxiosError();
    expect(isValidationError(error)).toBe(false);
  });

  it('should return false when response.data is undefined', () => {
    const error = new AxiosError();
    expect(isValidationError(error)).toBe(false);
  });

  it('should return false when message is not a string', () => {
    const error = new AxiosError();
    expect(isValidationError(error)).toBe(false);
  });

  it('should return false for non-axios errors', () => {
    const error = new Error('Regular error');
    expect(isValidationError(error)).toBe(false);
  });
});
