import { describe, expect, it } from 'vitest';
import { createNodeEdges, getRoleTreeNodes } from '../../getNodesAndEdgesFromStructure';

describe('getRoleTreeNodes & createNodeEdges', () => {
  it('should create correct nodes', () => {
    expect(getRoleTreeNodes(mockStructure, 'roleTreeNode', true)).toEqual([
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
          factFindStatus: undefined,
          mobileNumber: undefined,
          meta: {
            consolidatedGroupName: '',
            purpose: '',
          },
          kindName: 'Partnership',
          kindId: '5-3',
          partKindName: 'Primary Entity',
          partKindId: '3-2',
          privacyStatus: undefined,
          brokerAcknowledgementStatus: undefined,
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
          factFindStatus: undefined,
          mobileNumber: undefined,
          meta: {
            consolidatedGroupName: '',
            purpose: '',
          },
          kindName: 'Trust',
          kindId: '5-4',
          partKindName: 'Partner',
          partKindId: '3-7',
          privacyStatus: undefined,
          brokerAcknowledgementStatus: undefined,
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
          factFindStatus: undefined,
          mobileNumber: undefined,
          meta: {
            consolidatedGroupName: '',
            purpose: '',
          },
          kindName: 'Company',
          kindId: '5-2',
          partKindName: 'Partner',
          partKindId: '3-7',
          privacyStatus: undefined,
          brokerAcknowledgementStatus: undefined,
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
          factFindStatus: 'Not Sent',
          mobileNumber: '03-2907-3014',
          meta: {
            consolidatedGroupName: '',
            purpose: '',
          },
          kindName: 'Individual',
          kindId: '4-2',
          partKindName: 'Director',
          partKindId: '3-4',
          privacyStatus: 'Not Sent',
          brokerAcknowledgementStatus: 'Not Sent',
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
          factFindStatus: undefined,
          mobileNumber: undefined,
          meta: {
            consolidatedGroupName: '',
            purpose: '',
          },
          kindName: 'Trust',
          kindId: '5-4',
          partKindName: 'Partner',
          partKindId: '3-7',
          privacyStatus: undefined,
          brokerAcknowledgementStatus: undefined,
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
          factFindStatus: 'Not Sent',
          mobileNumber: '5486 9106',
          meta: {
            consolidatedGroupName: '',
            purpose: '',
          },
          kindName: 'Individual',
          kindId: '4-2',
          partKindName: 'Director',
          partKindId: '3-4',
          privacyStatus: 'Not Sent',
          brokerAcknowledgementStatus: 'Not Sent',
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
          factFindStatus: 'Not Sent',
          mobileNumber: '+61.2.5743.4873',
          meta: {
            consolidatedGroupName: '',
            purpose: '',
          },
          kindName: 'Individual',
          kindId: '4-2',
          partKindName: 'Director',
          partKindId: '3-4',
          privacyStatus: 'Not Sent',
          brokerAcknowledgementStatus: 'Not Sent',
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
          factFindStatus: 'Not Sent',
          mobileNumber: '03-2132-0306',
          meta: {
            consolidatedGroupName: '',
            purpose: '',
          },
          kindName: 'Individual',
          kindId: '4-2',
          partKindName: 'Partner',
          partKindId: '3-7',
          privacyStatus: 'Not Sent',
          brokerAcknowledgementStatus: 'Not Sent',
        },
        draggable: false,
      },
    ]);
  });

  it('should create correct edges', () => {
    expect(createNodeEdges(mockStructure)).toEqual([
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

export const mockStructure: App.ApplicationForms.RoleTree.Data.Responses.NodeData = {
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
  children: [
    {
      id: '161600741509672960',
      kind: {
        id: '3-7',
        name: 'Partner',
      },
      entity: {
        id: '161600741501284352',
        kind: {
          id: '5-4',
          name: 'Trust',
        },
        parentKind: {
          id: '5-1',
          name: 'Business',
        },
        name: 'Cleta Glover',
        abn: '85661663681',
        acn: '000500005',
      },
      children: [
        {
          id: '161600741593559040',
          kind: {
            id: '3-7',
            name: 'Partner',
          },
          entity: {
            id: '161600741580976128',
            kind: {
              id: '5-2',
              name: 'Company',
            },
            parentKind: {
              id: '5-1',
              name: 'Business',
            },
            name: 'Vandelay Industries',
            abn: '85661663681',
            acn: '001000004',
          },
          children: [
            {
              id: '161600741622919168',
              kind: {
                id: '3-4',
                name: 'Director',
              },
              entity: {
                id: '161600741601947648',
                kind: {
                  id: '4-2',
                  name: 'Individual',
                },
                parentKind: {
                  id: '4-1',
                  name: 'Person',
                },
                name: 'Libbie Conroy Kihn',
                phone: '03-2907-3014',
                email: 'hirthe.gerson@example.net',
                privacyStatus: 'Not Sent',
                brokerAcknowledgementStatus: 'Not Sent',
                factFindStatus: 'Not Sent',
              },
              children: [],
              meta: {
                purpose: '',
                consolidatedGroupName: '',
              },
            },
          ],
          meta: {
            purpose: '',
            consolidatedGroupName: '',
          },
        },
      ],
      meta: {
        purpose: '',
        consolidatedGroupName: '',
      },
    },
    {
      id: '161600741522255872',
      kind: {
        id: '3-7',
        name: 'Partner',
      },
      entity: {
        id: '161600741518061568',
        kind: {
          id: '5-4',
          name: 'Trust',
        },
        parentKind: {
          id: '5-1',
          name: 'Business',
        },
        name: 'Evans Pacocha',
        abn: '85661663681',
        acn: '001000004',
      },
      children: [
        {
          id: '161600741639696384',
          kind: {
            id: '3-4',
            name: 'Director',
          },
          entity: {
            id: '161600741627113472',
            kind: {
              id: '4-2',
              name: 'Individual',
            },
            parentKind: {
              id: '4-1',
              name: 'Person',
            },
            name: 'Marco Emard Von',
            phone: '5486 9106',
            email: 'davis.arlene@example.org',
            privacyStatus: 'Not Sent',
            brokerAcknowledgementStatus: 'Not Sent',
            factFindStatus: 'Not Sent',
          },
          children: [],
          meta: {
            purpose: '',
            consolidatedGroupName: '',
          },
        },
        {
          id: '161600741652279296',
          kind: {
            id: '3-4',
            name: 'Director',
          },
          entity: {
            id: '161600741648084992',
            kind: {
              id: '4-2',
              name: 'Individual',
            },
            parentKind: {
              id: '4-1',
              name: 'Person',
            },
            name: 'Fletcher Labadie Lind',
            phone: '+61.2.5743.4873',
            email: 'mmedhurst@example.net',
            privacyStatus: 'Not Sent',
            brokerAcknowledgementStatus: 'Not Sent',
            factFindStatus: 'Not Sent',
          },
          children: [],
          meta: {
            purpose: '',
            consolidatedGroupName: '',
          },
        },
      ],
      meta: {
        purpose: '',
        consolidatedGroupName: '',
      },
    },
    {
      id: '161600741576781824',
      kind: {
        id: '3-7',
        name: 'Partner',
      },
      entity: {
        id: '161600741560004608',
        kind: {
          id: '4-2',
          name: 'Individual',
        },
        parentKind: {
          id: '4-1',
          name: 'Person',
        },
        name: 'Cecil Cremin Cronin',
        phone: '03-2132-0306',
        email: 'gdickens@example.net',
        privacyStatus: 'Not Sent',
        brokerAcknowledgementStatus: 'Not Sent',
        factFindStatus: 'Not Sent',
      },
      children: [],
      meta: {
        purpose: '',
        consolidatedGroupName: '',
      },
    },
  ],
  meta: {
    purpose: '',
    consolidatedGroupName: '',
  },
};
