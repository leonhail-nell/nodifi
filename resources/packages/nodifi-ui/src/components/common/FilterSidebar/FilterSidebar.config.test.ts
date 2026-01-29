import { describe, expect, it } from 'vitest';
import { parseAsBooleanInteger, parseAsEnumOption, parseAsFilterOption, parseAsOptionId } from './FilterSidebar.config';

describe('FilterSidebar.config', () => {
  describe('parseAsFilterOption', () => {
    it('parses id:label format correctly', () => {
      const result = parseAsFilterOption.parse('270502249084252160:John Doe');
      expect(result).toEqual({ id: '270502249084252160', label: 'John Doe' });
    });

    it('handles labels with colons', () => {
      const result = parseAsFilterOption.parse('123:Name: With: Colons');
      expect(result).toEqual({ id: '123', label: 'Name: With: Colons' });
    });

    it('serializes FilterOption to id:label format', () => {
      const result = parseAsFilterOption.serialize({
        id: '270502249084252160',
        label: 'John Doe',
      });
      expect(result).toBe('270502249084252160:John Doe');
    });

    it('serializes options with colons in label', () => {
      const result = parseAsFilterOption.serialize({
        id: '123',
        label: 'Name: With: Colons',
      });
      expect(result).toBe('123:Name: With: Colons');
    });

    it('compares options by id', () => {
      const option1 = { id: '123', label: 'Label 1' };
      const option2 = { id: '123', label: 'Label 2' };
      const option3 = { id: '456', label: 'Label 1' };

      expect(parseAsFilterOption.eq(option1, option2)).toBe(true);
      expect(parseAsFilterOption.eq(option1, option3)).toBe(false);
    });
  });

  describe('parseAsEnumOption', () => {
    it('parses enum value correctly', () => {
      const result = parseAsEnumOption.parse('ACTIVE');
      expect(result).toEqual({ id: 'ACTIVE', label: 'ACTIVE' });
    });

    it('serializes EnumOption to id only', () => {
      const result = parseAsEnumOption.serialize({
        id: 'ACTIVE',
        label: 'Active Status',
      });
      expect(result).toBe('ACTIVE');
    });

    it('compares options by id', () => {
      const option1 = { id: 'ACTIVE', label: 'Active' };
      const option2 = { id: 'ACTIVE', label: 'Different Label' };
      const option3 = { id: 'INACTIVE', label: 'Inactive' };

      expect(parseAsEnumOption.eq(option1, option2)).toBe(true);
      expect(parseAsEnumOption.eq(option1, option3)).toBe(false);
    });
  });

  describe('parseAsOptionId', () => {
    it('parses id with empty label', () => {
      const result = parseAsOptionId.parse('270502249084252160');
      expect(result).toEqual({ id: '270502249084252160', label: '' });
    });

    it('serializes to id only', () => {
      const result = parseAsOptionId.serialize({
        id: '270502249084252160',
        label: 'John Doe',
      });
      expect(result).toBe('270502249084252160');
    });

    it('compares options by id', () => {
      const option1 = { id: '123', label: '' };
      const option2 = { id: '123', label: 'Some Label' };
      const option3 = { id: '456', label: '' };

      expect(parseAsOptionId.eq(option1, option2)).toBe(true);
      expect(parseAsOptionId.eq(option1, option3)).toBe(false);
    });
  });

  describe('parseAsBooleanInteger', () => {
    it('parses "1" as true', () => {
      const result = parseAsBooleanInteger.parse('1');
      expect(result).toBe(true);
    });

    it('parses "0" as false', () => {
      const result = parseAsBooleanInteger.parse('0');
      expect(result).toBe(false);
    });

    it('parses any other string as false', () => {
      expect(parseAsBooleanInteger.parse('2')).toBe(false);
      expect(parseAsBooleanInteger.parse('true')).toBe(false);
      expect(parseAsBooleanInteger.parse('')).toBe(false);
    });

    it('serializes true to "1"', () => {
      const result = parseAsBooleanInteger.serialize(true);
      expect(result).toBe('1');
    });

    it('serializes false to "0"', () => {
      const result = parseAsBooleanInteger.serialize(false);
      expect(result).toBe('0');
    });
  });
});
