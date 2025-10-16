import { expect, it } from 'vitest';
import { getServerError } from '../../getServerError';

it.each([
  [
    {
      response: {
        data: {
          status: 'error',
          message: ['The email must be a valid email address.'],
          fields: ['email'],
        },
      },
    },
    'The email must be a valid email address.',
  ],
  [
    {
      response: {
        data: {
          message: 'The email must be a valid email address.',
          errors: {
            email: ['The email must be a valid email address.'],
          },
        },
      },
    },
    'The email must be a valid email address.',
  ],
  [
    {
      data: {
        status: 'error',
        message: ['The email must be a valid email address.'],
        fields: ['email'],
      },
    },
    'The email must be a valid email address.',
  ],
  [
    {
      data: {
        message: 'The email must be a valid email address.',
        errors: {
          email: ['The email must be a valid email address.'],
        },
      },
    },
    'The email must be a valid email address.',
  ],
  [
    {
      status: 'error',
      message: ['The email must be a valid email address.'],
      fields: ['email'],
    },
    'The email must be a valid email address.',
  ],
  [
    {
      message: 'The email must be a valid email address.',
      errors: {
        email: ['The email must be a valid email address.'],
      },
    },
    'The email must be a valid email address.',
  ],
  [
    {
      status: 'error',
      message: [],
      fields: [],
    },
    '',
  ],
  [
    {
      foo: 'bar',
    },
    '',
  ],
  [
    {
      status: 'error',
      message: {
        foo: 'bar',
      },
      fields: ['email'],
    },
    '',
  ],
])('retrieves the server error from response payloads', (payload: unknown, expected: string) => {
  expect(getServerError(payload)).toBe(expected);
});
