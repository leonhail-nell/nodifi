import { NodifiEnumKindsPerson } from '@nodifi/types';
import { ensurePersonOrBusinessKindId } from '@nodifi/utils';
import { describe, expect, it } from 'vitest';

describe('ensurePersonOrBusinessKindId', () => {
  it('should return 4-1', () => {
    expect(ensurePersonOrBusinessKindId(NodifiEnumKindsPerson.Person)).toBe(NodifiEnumKindsPerson.Person);
  });

  it('should return 5-1', () => {
    expect(ensurePersonOrBusinessKindId(NodifiEnumKindsPerson.Person)).toBe(NodifiEnumKindsPerson.Person);
  });

  it('should throw for undefined', () => {
    expect(() => ensurePersonOrBusinessKindId(undefined)).toThrowError();
  });

  it('should throw for empty string', () => {
    expect(() => ensurePersonOrBusinessKindId('')).toThrowError();
  });

  it('should throw for invalid kind', () => {
    expect(() => ensurePersonOrBusinessKindId(NodifiEnumKindsPerson.Individual)).toThrowError();
  });
});
