/**
 * ApplicationError is a custom error class that extends the native Error class.
 */
export class ApplicationError extends Error {
  data: { status?: number; id?: string } = {};

  constructor(message: string, data?: { status?: number; id?: string }) {
    super(message);
    this.name = 'ApplicationError';
    this.data = { ...data };
  }
}

/**
 * Check if the error is an instance of ApplicationError.
 */
export function isApplicationError(error: unknown): error is ApplicationError {
  return error instanceof ApplicationError;
}
