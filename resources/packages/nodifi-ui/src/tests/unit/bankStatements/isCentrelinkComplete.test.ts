import { describe, expect, it } from 'vitest';
import { isCentrelinkComplete } from '../../../utils/bankStatements/';

describe('isCentrelinkComplete', () => {
  it.each([
    [new MessageEvent<unknown>('', { data: '{"myGovStatus":"COMPLETE"}' }), true],
    [new MessageEvent<unknown>('', { data: '{"myGovStatussss":"COMPLETE"}' }), false],
    [new MessageEvent<unknown>('', { data: '{"myGovStatus":"FAIL"}' }), false],
    [new MessageEvent<unknown>('', { data: '{myGovStatus:"FAIL"}' }), false],
    [new MessageEvent<unknown>('', { data: 'asdfgdsf' }), false],
    [new MessageEvent<unknown>('', { data: '[iFrameSizer]iFrameResizer0:270:600:init' }), false],
    [
      new MessageEvent<unknown>('', {
        data: '{"source":"BankStatements-SingleCustomerView","event":"submit_all","status":"success"}',
      }),
      false,
    ],
  ])(
    'parses a post message from the bank statements centrelink iframe',
    (message: MessageEvent<unknown>, expected: boolean) => {
      expect(isCentrelinkComplete(message)).toBe(expected);
    }
  );
});
