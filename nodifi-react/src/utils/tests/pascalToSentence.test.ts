import { describe, expect, it } from 'vitest';
import { pascalToSentence } from '../common/pascalToSentence';

describe('pascalToSentence function', () => {
  it('should convert a pascal case string to a sentence', () => {
    expect(pascalToSentence('PascalCase')).toBe('Pascal Case');
    expect(pascalToSentence('PascalCaseString')).toBe('Pascal Case String');
    expect(pascalToSentence('PascalCaseStringWithMoreWords')).toBe('Pascal Case String With More Words');
  });
});
