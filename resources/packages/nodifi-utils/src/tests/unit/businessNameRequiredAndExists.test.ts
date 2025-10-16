import { NodifiEnumValuesRelationship } from '@nodifi/types';
import { describe, expect, test } from 'vitest';
import { businessNameRequiredAndExists } from '../../businessNameRequiredAndExists';

describe('Business name required and exists fn', () => {
  test.each([
    { relationship: NodifiEnumValuesRelationship.Accountant, businessName: '', expected: false },
    { relationship: NodifiEnumValuesRelationship.Trade, businessName: '', expected: false },
    { relationship: NodifiEnumValuesRelationship.WorkColleague, businessName: '', expected: false },
    { relationship: NodifiEnumValuesRelationship.LandlordREAgent, businessName: '', expected: false },
    { relationship: NodifiEnumValuesRelationship.Accountant, businessName: 'Business Name', expected: true },
    { relationship: NodifiEnumValuesRelationship.LandlordREAgent, businessName: 'Business Name', expected: true },
    { relationship: NodifiEnumValuesRelationship.WorkColleague, businessName: 'Business Name', expected: true },
  ])('businessNameRequiredAndExists($a, $b) -> $expected', ({ relationship, businessName, expected }) => {
    expect(businessNameRequiredAndExists(relationship, businessName)).toBe(expected);
  });
});
