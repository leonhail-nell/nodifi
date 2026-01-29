import { isAxiosError } from 'axios';
import { useEffect, useState } from 'react';

interface ValidationErrorResponse {
  errors: Record<string, string | string[]>;
}

/**
 * Custom hook to convert API validation errors (422) to a typed error object.
 *
 * @param error - Error object from React Query or similar
 * @returns Typed object mapping field names to error messages, or undefined if no validation errors
 *
 * @example
 * ```tsx
 * interface FilterErrors {
 *   assignedTo?: string;
 *   product?: string;
 *   lender?: string;
 * }
 *
 * const { error } = useQuery({ ... });
 * const fieldErrors = useApiValidationErrors<FilterErrors>(error);
 *
 * <FilterSidebar errors={fieldErrors} />
 * ```
 */
export const useApiValidationErrors = <T extends Record<string, string | undefined> = Record<string, string>>(
  error: unknown
): Partial<T> | undefined => {
  const [fieldErrors, setFieldErrors] = useState<Partial<T> | undefined>(undefined);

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

      const converted = Object.fromEntries(
        Object.entries(validationErrors).map(([field, messages]) => {
          const message = Array.isArray(messages) ? messages[0] : messages;
          return [field, message];
        })
      ) as Partial<T>;

      setFieldErrors(converted);
    } else {
      setFieldErrors(undefined);
    }
  }, [error]);

  return fieldErrors;
};
