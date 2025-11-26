import { describe, expect, it } from 'vitest';
import { getOrdinalSuffix } from '../../getOrdinalSuffix';

describe('getPercentageFees function', () => {
  it('should return correct number suffix', () => {
    expect(getOrdinalSuffix(1)).toEqual('st');
    expect(getOrdinalSuffix(2)).toEqual('nd');
    expect(getOrdinalSuffix(3)).toEqual('rd');
    expect(getOrdinalSuffix(4)).toEqual('th');
    expect(getOrdinalSuffix(11)).toEqual('th');
    expect(getOrdinalSuffix(12)).toEqual('th');
    expect(getOrdinalSuffix(13)).toEqual('th');
    expect(getOrdinalSuffix(14)).toEqual('th');
  });
});
