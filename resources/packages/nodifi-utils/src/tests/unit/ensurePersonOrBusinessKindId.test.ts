import { NodifiEnumKindsPerson } from '@nodifi/types';
import { describe, expect, it } from 'vitest';
import { ensurePersonOrBusinessKindId } from '../../ensurePersonOrBusinessKindId';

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
