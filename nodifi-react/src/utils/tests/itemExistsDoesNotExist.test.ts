import { describe, expect, it } from 'vitest';
import { itemDoesNotExist, itemExists } from '../common/itemExistsDoesNotExist';

describe('itemExists function', () => {
  it('should check item if exist', () => {
    expect(itemExists(['1', '2'], '1')).toBe(true);
    expect(itemExists(['1', '2'], '3')).toBe(false);
  });
});

describe('itemDoesNotExist function', () => {
  it('should check item if not exist', () => {
    expect(itemDoesNotExist(['1', '2'], '1')).toBe(false);
    expect(itemDoesNotExist(['1', '2'], '3')).toBe(true);
  });
});
