import { describe, expect, it } from 'vitest';
import { transformAppNameForPdf } from '../../transformAppNameForPdf';

describe('transformAppNameForPdf function', () => {
  it('should transform long name to limit 32 characters', () => {
    expect(transformAppNameForPdf('Lorem Ipsum is simply dummy text of the printing')).toBe(
      'loremipsumissimplydummytextofthe'
    );
  });

  it('should transform name to lowercase', () => {
    expect(transformAppNameForPdf('THisisTEstNaMe')).toBe('thisistestname');
  });

  it('should transform name to remove special characters', () => {
    expect(transformAppNameForPdf('this Is, a test Nam#, with $pecial Cha#racters')).toBe(
      'thisisatestnamwithpecialcharacte'
    );
  });

  it('should transform empty name', () => {
    expect(transformAppNameForPdf('')).toBe('');
  });
});
