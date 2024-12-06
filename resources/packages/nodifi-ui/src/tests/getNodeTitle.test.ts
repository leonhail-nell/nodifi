import {
  businessSpvWithPurpose,
  individualSpv,
  individualSpvWithPurpose,
  structure,
  structure2,
} from '@/pages/CommercialLending/Discovery/mockStructure.fixtures';
import { getNodeTitle } from '@/utils';
import { describe, expect, it } from 'vitest';

describe('getNodeTitle', () => {
  it('should display correct title for applicant', () => {
    expect(getNodeTitle(structure)).toEqual('Primary Entity');
  });

  it('should display default title for business spv', () => {
    expect(getNodeTitle(structure2)).toEqual('Special Purpose Vehicle');
  });

  it('should display correct title for business spv ', () => {
    expect(getNodeTitle(businessSpvWithPurpose)).toEqual('Business SPV Purpose');
  });

  it('should display default title for individual spv', () => {
    expect(getNodeTitle(individualSpv)).toEqual('Individual');
  });

  it('should display correct title for individual spv', () => {
    expect(getNodeTitle(individualSpvWithPurpose)).toEqual('Individual SPV Purpose');
  });
});
