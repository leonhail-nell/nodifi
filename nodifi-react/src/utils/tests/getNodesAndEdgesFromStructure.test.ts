import { structure } from '@/pages/CommercialLending/Discovery/mockStructure';
import { createNodeEdges, getRoleTreeNodes } from '@/utils';
import { describe, expect, it } from 'vitest';

describe('getRoleTreeNodes & createNodeEdges', () => {
  it('should create correct nodes', () => {
    expect(getRoleTreeNodes(structure)).toEqual([
      {
        id: '3hJk9Pq7',
        position: {
          x: 0,
          y: 0,
        },
        type: 'roleTreeNode',
        data: {
          nodeId: '3hJk9Pq7',
          abn: '123 456 789 11',
          acn: '123 456 789 11',
          email: 'email@name.com',
          entityName: 'entity-1-name',
          mobileNumber: '0400 000 000',
          kindName: 'Partnership',
          kindId: '5-3',
          partKindName: 'Applicant',
          partKindId: '3-2',
        },
        draggable: false,
      },
      {
        id: 'L6dE8fGh',
        position: {
          x: 0,
          y: 0,
        },
        type: 'roleTreeNode',
        data: {
          nodeId: 'L6dE8fGh',
          abn: '123 456 789 11',
          acn: '123 456 789 11',
          email: 'email@name.com',
          entityName: 'entity-2-name',
          mobileNumber: '0400 000 000',
          kindName: 'Trust',
          kindId: '5-4',
          partKindName: 'Partner',
          partKindId: '3-7',
        },
        draggable: false,
      },
      {
        id: 'Qw3e5Rt6',
        position: {
          x: 0,
          y: 0,
        },
        type: 'roleTreeNode',
        data: {
          nodeId: 'Qw3e5Rt6',
          abn: '123 456 789 11',
          acn: '123 456 789 11',
          email: 'email@name.com',
          entityName: 'entity-3-name',
          mobileNumber: '0400 000 000',
          kindName: 'Company',
          kindId: '5-2',
          partKindName: 'Trustee',
          partKindId: '3-13',
        },
        draggable: false,
      },
      {
        id: 'M4n5b6Vc',
        position: {
          x: 0,
          y: 0,
        },
        type: 'roleTreeNode',
        data: {
          nodeId: 'M4n5b6Vc',
          abn: '123 456 789 11',
          acn: '123 456 789 11',
          entityName: 'entity-4-name',
          email: 'email@name.com',
          mobileNumber: '0400 000 000',
          kindName: 'Individual',
          kindId: '4-2',
          partKindName: 'Director',
          partKindId: '3-4',
        },
        draggable: false,
      },
      {
        id: '8aS9dFgH',
        position: {
          x: 0,
          y: 0,
        },
        type: 'roleTreeNode',
        data: {
          nodeId: '8aS9dFgH',
          abn: '123 456 789 11',
          acn: '123 456 789 11',
          entityName: 'entity-5-name',
          email: 'email@name.com',
          mobileNumber: '0400 000 000',
          kindName: 'Trust',
          kindId: '5-4',
          partKindName: 'Partner',
          partKindId: '3-7',
        },
        draggable: false,
      },
      {
        id: 'Q1w2e3R4',
        position: {
          x: 0,
          y: 0,
        },
        type: 'roleTreeNode',
        data: {
          nodeId: 'Q1w2e3R4',
          abn: '123 456 789 11',
          acn: '123 456 789 11',
          entityName: 'entity-5-name',
          email: 'email@name.com',
          mobileNumber: '0400 000 000',
          kindName: 'Individual',
          kindId: '4-2',
          partKindName: 'Director',
          partKindId: '3-4',
        },
        draggable: false,
      },
      {
        id: 'pO8i9U0j',
        position: {
          x: 0,
          y: 0,
        },
        type: 'roleTreeNode',
        data: {
          nodeId: 'pO8i9U0j',
          abn: '123 456 789 11',
          acn: '123 456 789 11',
          entityName: 'entity-6-name',
          email: 'email@name.com',
          mobileNumber: '0400 000 000',
          kindName: 'Individual',
          kindId: '4-2',
          partKindName: 'Director',
          partKindId: '3-4',
        },
        draggable: false,
      },
      {
        id: 'hJ5k6L7z',
        position: {
          x: 0,
          y: 0,
        },
        type: 'roleTreeNode',
        data: {
          nodeId: 'hJ5k6L7z',
          abn: '123 456 789 11',
          acn: '123 456 789 11',
          entityName: 'entity-7-name',
          email: 'email@name.com',
          mobileNumber: '0400 000 000',
          kindName: 'Individual',
          kindId: '4-2',
          partKindName: 'Partner',
          partKindId: '3-7',
        },
        draggable: false,
      },
    ]);
  });

  it('should create correct edges', () => {
    expect(createNodeEdges(structure)).toEqual([
      {
        id: 'edge-3hJk9Pq7-0',
        type: 'step',
        source: '3hJk9Pq7',
        sourceHandle: 'b',
        target: 'L6dE8fGh',
      },
      {
        id: 'edge-L6dE8fGh-0',
        type: 'step',
        source: 'L6dE8fGh',
        sourceHandle: 'b',
        target: 'Qw3e5Rt6',
      },
      {
        id: 'edge-Qw3e5Rt6-0',
        type: 'step',
        source: 'Qw3e5Rt6',
        sourceHandle: 'b',
        target: 'M4n5b6Vc',
      },
      {
        id: 'edge-3hJk9Pq7-1',
        type: 'step',
        source: '3hJk9Pq7',
        sourceHandle: 'b',
        target: '8aS9dFgH',
      },
      {
        id: 'edge-8aS9dFgH-0',
        type: 'step',
        source: '8aS9dFgH',
        sourceHandle: 'b',
        target: 'Q1w2e3R4',
      },
      {
        id: 'edge-8aS9dFgH-1',
        type: 'step',
        source: '8aS9dFgH',
        sourceHandle: 'b',
        target: 'pO8i9U0j',
      },
      {
        id: 'edge-3hJk9Pq7-2',
        type: 'step',
        source: '3hJk9Pq7',
        sourceHandle: 'b',
        target: 'hJ5k6L7z',
      },
    ]);
  });
});
