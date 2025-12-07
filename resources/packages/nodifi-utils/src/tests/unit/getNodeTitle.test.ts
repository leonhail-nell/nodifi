import { describe, expect, it } from 'vitest';
import { getNodeTitle } from '../../getNodeTitle';

describe('getNodeTitle', () => {
  it('should display correct title for applicant', () => {
    expect(getNodeTitle(mockStructure)).toEqual('Primary Entity');
  });

  it('should display default title for business spv', () => {
    expect(
      getNodeTitle({
        ...mockStructure,
        kind: {
          id: '3-15',
          name: 'Special Purpose Vehicle',
        },
      })
    ).toEqual('Special Purpose Vehicle');
  });

  it('should display correct title for business spv ', () => {
    expect(
      getNodeTitle({
        ...mockStructure,
        kind: {
          id: '3-15',
          name: 'Special Purpose Vehicle',
        },
        meta: {
          ...mockStructure.meta,
          purpose: 'Business SPV Purpose',
        },
      })
    ).toEqual('Business SPV Purpose');
  });

  it('should display default title for individual spv', () => {
    expect(
      getNodeTitle({
        ...mockStructure,
        kind: {
          id: '3-15',
          name: 'Special Purpose Vehicle',
        },
        entity: {
          ...mockStructure.entity,
          kind: {
            id: '4-2',
            name: 'Individual',
          },
        },
      })
    ).toEqual('Individual');
  });

  it('should display correct title for individual spv', () => {
    expect(
      getNodeTitle({
        ...mockStructure,
        kind: {
          id: '3-15',
          name: 'Special Purpose Vehicle',
        },
        meta: {
          ...mockStructure.meta,
          purpose: 'Individual SPV Purpose',
        },
      })
    ).toEqual('Individual SPV Purpose');
  });
});

const mockStructure: App.ApplicationForms.RoleTree.Data.Responses.NodeData = {
  id: '161600741484507136',
  kind: {
    id: '3-2',
    name: 'Applicant',
  },
  entity: {
    id: '161600741471924224',
    kind: {
      id: '5-3',
      name: 'Partnership',
    },
    parentKind: {
      id: '5-1',
      name: 'Business',
    },
    name: 'Partner Industries',
    abn: '85661663681',
    acn: '002249998',
  },
  children: [],
  meta: {
    purpose: '',
    consolidatedGroupName: '',
    financialScorecardId: '',
    isRootNode: false,
  },
};
