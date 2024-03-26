import { structure } from '@/pages/CommercialLending/Discovery/mockStructure.fixtures';
import { createNodeEdges, getRoleTreeNodes } from '@/utils';
import { describe, expect, it } from 'vitest';

describe('getRoleTreeNodes & createNodeEdges', () => {
  it('should create correct nodes', () => {
    expect(getRoleTreeNodes(structure)).toEqual([
      {
        id: '161600741484507136',
        position: {
          x: 0,
          y: 0,
        },
        type: 'roleTreeNode',
        data: {
          nodeId: '161600741484507136',
          abn: '85661663681',
          acn: '002249998',
          email: undefined,
          entityName: 'Partner Industries',
          mobileNumber: undefined,
          meta: {
            consolidatedGroupName: '',
            purpose: '',
          },
          kindName: 'Partnership',
          kindId: '5-3',
          partKindName: 'Primary Borrower',
          partKindId: '3-2',
        },
        draggable: false,
      },
      {
        id: '161600741509672960',
        position: {
          x: 0,
          y: 0,
        },
        type: 'roleTreeNode',
        data: {
          nodeId: '161600741509672960',
          abn: '85661663681',
          acn: '000500005',
          email: undefined,
          entityName: 'Cleta Glover',
          mobileNumber: undefined,
          meta: {
            consolidatedGroupName: '',
            purpose: '',
          },
          kindName: 'Trust',
          kindId: '5-4',
          partKindName: 'Partner',
          partKindId: '3-7',
        },
        draggable: false,
      },
      {
        id: '161600741593559040',
        position: {
          x: 0,
          y: 0,
        },
        type: 'roleTreeNode',
        data: {
          nodeId: '161600741593559040',
          abn: '85661663681',
          acn: '001000004',
          email: undefined,
          entityName: 'Vandelay Industries',
          mobileNumber: undefined,
          meta: {
            consolidatedGroupName: '',
            purpose: '',
          },
          kindName: 'Company',
          kindId: '5-2',
          partKindName: 'Partner',
          partKindId: '3-7',
        },
        draggable: false,
      },
      {
        id: '161600741622919168',
        position: {
          x: 0,
          y: 0,
        },
        type: 'roleTreeNode',
        data: {
          nodeId: '161600741622919168',
          abn: undefined,
          acn: undefined,
          entityName: 'Libbie Conroy Kihn',
          email: 'hirthe.gerson@example.net',
          mobileNumber: '03-2907-3014',
          meta: {
            consolidatedGroupName: '',
            purpose: '',
          },
          kindName: 'Individual',
          kindId: '4-2',
          partKindName: 'Director',
          partKindId: '3-4',
        },
        draggable: false,
      },
      {
        id: '161600741522255872',
        position: {
          x: 0,
          y: 0,
        },
        type: 'roleTreeNode',
        data: {
          nodeId: '161600741522255872',
          abn: '85661663681',
          acn: '001000004',
          entityName: 'Evans Pacocha',
          email: undefined,
          mobileNumber: undefined,
          meta: {
            consolidatedGroupName: '',
            purpose: '',
          },
          kindName: 'Trust',
          kindId: '5-4',
          partKindName: 'Partner',
          partKindId: '3-7',
        },
        draggable: false,
      },
      {
        id: '161600741639696384',
        position: {
          x: 0,
          y: 0,
        },
        type: 'roleTreeNode',
        data: {
          nodeId: '161600741639696384',
          abn: undefined,
          acn: undefined,
          entityName: 'Marco Emard Von',
          email: 'davis.arlene@example.org',
          mobileNumber: '5486 9106',
          meta: {
            consolidatedGroupName: '',
            purpose: '',
          },
          kindName: 'Individual',
          kindId: '4-2',
          partKindName: 'Director',
          partKindId: '3-4',
        },
        draggable: false,
      },
      {
        id: '161600741652279296',
        position: {
          x: 0,
          y: 0,
        },
        type: 'roleTreeNode',
        data: {
          nodeId: '161600741652279296',
          abn: undefined,
          acn: undefined,
          entityName: 'Fletcher Labadie Lind',
          email: 'mmedhurst@example.net',
          mobileNumber: '+61.2.5743.4873',
          meta: {
            consolidatedGroupName: '',
            purpose: '',
          },
          kindName: 'Individual',
          kindId: '4-2',
          partKindName: 'Director',
          partKindId: '3-4',
        },
        draggable: false,
      },
      {
        id: '161600741576781824',
        position: {
          x: 0,
          y: 0,
        },
        type: 'roleTreeNode',
        data: {
          nodeId: '161600741576781824',
          abn: undefined,
          acn: undefined,
          entityName: 'Cecil Cremin Cronin',
          email: 'gdickens@example.net',
          mobileNumber: '03-2132-0306',
          meta: {
            consolidatedGroupName: '',
            purpose: '',
          },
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
        id: 'edge-161600741484507136-0',
        type: 'step',
        source: '161600741484507136',
        sourceHandle: 'b',
        target: '161600741509672960',
      },
      {
        id: 'edge-161600741509672960-0',
        type: 'step',
        source: '161600741509672960',
        sourceHandle: 'b',
        target: '161600741593559040',
      },
      {
        id: 'edge-161600741593559040-0',
        type: 'step',
        source: '161600741593559040',
        sourceHandle: 'b',
        target: '161600741622919168',
      },
      {
        id: 'edge-161600741484507136-1',
        type: 'step',
        source: '161600741484507136',
        sourceHandle: 'b',
        target: '161600741522255872',
      },
      {
        id: 'edge-161600741522255872-0',
        type: 'step',
        source: '161600741522255872',
        sourceHandle: 'b',
        target: '161600741639696384',
      },
      {
        id: 'edge-161600741522255872-1',
        type: 'step',
        source: '161600741522255872',
        sourceHandle: 'b',
        target: '161600741652279296',
      },
      {
        id: 'edge-161600741484507136-2',
        type: 'step',
        source: '161600741484507136',
        sourceHandle: 'b',
        target: '161600741576781824',
      },
    ]);
  });
});
