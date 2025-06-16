import { describe, expect, it } from 'vitest';
import { isMultibankComplete } from '../../../utils/bankStatements';

describe('isMultibankComplete', () => {
  it.each([
    [
      new MessageEvent<unknown>('', {
        data: '{"source":"BankStatements-SingleCustomerView","event":"submit_all","status":"success"}',
      }),
      true,
    ],
    [
      new MessageEvent<unknown>('', {
        data: '{"source":"BankStatements-SingleCustomerView","event":"submission_complete","status":"success"}',
      }),
      false,
    ],
    [
      new MessageEvent<unknown>('', {
        data: '{"source":"BankStatements-SingleCustomerView","event":"submit_all","status":"error"}',
      }),
      false,
    ],
    [
      new MessageEvent<unknown>('', {
        data: '{source:"BankStatements-SingleCustomerView","event":"submit_all","status":"success"}',
      }),
      false,
    ],
    [new MessageEvent<unknown>('', { data: '{"myGovStatus":"COMPLETE"}' }), false],
    [new MessageEvent<unknown>('', { data: 'asdfgdsf' }), false],
    [new MessageEvent<unknown>('', { data: '[iFrameSizer]iFrameResizer0:270:600:init' }), false],
  ])(
    'parses a post message from the bank statements multibank iframe',
    (message: MessageEvent<unknown>, expected: boolean) => {
      expect(isMultibankComplete(message)).toBe(expected);
    }
  );
});
