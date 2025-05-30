import { AxiosError, isAxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

export const isValidationError = (error: unknown): error is AxiosError<ValidationErrorResponse> => {
  return (
    isAxiosError(error) &&
    error.status === 422 &&
    error.response !== undefined &&
    typeof error.response.data?.message === 'string'
  );
};
