import { get, isArray } from 'lodash';

/**
 * Returns an error message from a non-2xx server response payload.
 */
export const getServerError = (data: unknown): string => {
  const message = get(data, 'response.data.message') ?? get(data, 'data.message') ?? get(data, 'message') ?? '';

  if (isArray(message) && message.length && typeof message[0] === 'string') return message[0];
  if (typeof message === 'string') return message;

  return '';
};
