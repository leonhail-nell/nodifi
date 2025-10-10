import { AxiosError, isAxiosError } from 'axios';

export const isValidationError = <T>(error: unknown): error is AxiosError<T> => {
  return (
    isAxiosError(error) &&
    error.status === 422 &&
    error.response !== undefined &&
    typeof error.response.data?.message === 'string'
  );
};
