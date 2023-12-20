import { describe, expect, it } from 'vitest';
import { createId } from '../common/createId';

describe('createId', () => {
  it('should return a string of the specified length', () => {
    const id = createId(10);
    expect(id).toHaveLength(10);
  });

  it('should return a string of length 8 when no length is specified', () => {
    const id = createId();
    expect(id).toHaveLength(8);
  });

  it('should generate unique ids', () => {
    const id1 = createId();
    const id2 = createId();
    expect(id1).not.toBe(id2);
  });
});
