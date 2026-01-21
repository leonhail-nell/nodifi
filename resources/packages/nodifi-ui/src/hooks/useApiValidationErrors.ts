import { isAxiosError } from 'axios';
import { useEffect, useState } from 'react';
import { FieldErrors, FieldValues } from 'react-hook-form';

interface ValidationErrorResponse {
  errors: Record<string, string | string[]>;
}

/**
 * Custom hook to convert API validation errors (422) to react-hook-form FieldErrors format.
 *
 * @param error - Error object from React Query or similar
 * @returns FieldErrors compatible with react-hook-form, or undefined if no validation errors
 *
 * @example
 * ```tsx
 * const { error } = useQuery({ ... });
 * const fieldErrors = useApiValidationErrors(error);
 *
 * <FilterSidebar errors={fieldErrors} />
 * ```
 */
export const useApiValidationErrors = (error: unknown): FieldErrors<FieldValues> | undefined => {
  const [fieldErrors, setFieldErrors] = useState<FieldErrors<FieldValues> | undefined>(undefined);

  useEffect(() => {
    if (!error) {
      setFieldErrors(undefined);
      return;
    }

    if (
      isAxiosError<ValidationErrorResponse>(error) &&
      error.response?.status === 422 &&
      error.response?.data?.errors
    ) {
      const validationErrors = error.response.data.errors;

      const converted: Record<string, { type: string; message: string }> = Object.fromEntries(
        Object.entries(validationErrors).map(([field, messages]) => {
          const message = Array.isArray(messages) ? messages[0] : messages;
          return [
            field,
            {
              type: 'server',
              message,
            },
          ];
        })
      );

      setFieldErrors(converted);
    } else {
      setFieldErrors(undefined);
    }
  }, [error]);

  return fieldErrors;
};
