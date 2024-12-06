import { NodeData } from '@/types';
import { NodifiEnumKindsPart, NodifiEnumKindsPerson, NodifiEnumValuesApplicationType } from '@/types/enums';
import dagre from 'dagre';
import { Edge, Node, Position } from 'reactflow';
import 'reactflow/dist/style.css';

export const NODE_WIDTH = 280;
export const NODE_HEIGHT = 130;

export const getLayoutedElements = ({ nodes, edges }: { nodes: Node<NodeData>[]; edges: Edge[] }) => {
  const dagreGraph = new dagre.graphlib.Graph();

  dagreGraph.setDefaultEdgeLabel(() => ({}));

  dagreGraph.setGraph({ rankdir: 'TB' });

  nodes.forEach((node) => {
    dagreGraph.setNode(node.id, { width: NODE_WIDTH, height: NODE_HEIGHT });
  });

  edges.forEach((edge) => {
    dagreGraph.setEdge(edge.source, edge.target);
  });

  dagre.layout(dagreGraph);

  nodes.forEach((node) => {
    const nodeWithPosition = dagreGraph.node(node.id);
    node.targetPosition = Position.Top;
    node.sourcePosition = Position.Bottom;

    // Shift the dagre node position (anchor=center center) to the top left
    // so it matches the React Flow node anchor point (top left).
    node.position = {
      x: nodeWithPosition.x - NODE_WIDTH / 4,
      y: nodeWithPosition.y - NODE_HEIGHT / 4,
    };

    return node;
  });

  return { nodes, edges };
};

export function getNodesAndEdgesFromStructure(
  structure: App.ApplicationForms.RoleTree.Data.Responses.NodeData,
  type: string
): {
  nodes: Node<NodeData>[];
  edges: Edge[];
} {
  return getLayoutedElements({ nodes: getRoleTreeNodes(structure, type), edges: createNodeEdges(structure) });
}

const getPartKindName = (structure: App.ApplicationForms.RoleTree.Data.Responses.NodeData) => {
  if (structure.kind.id === NodifiEnumKindsPart.Applicant) {
    switch (structure.meta.applicationType) {
      case NodifiEnumValuesApplicationType.CommercialCompany:
      case NodifiEnumValuesApplicationType.CommercialPAYGChattelMortgage:
      case NodifiEnumValuesApplicationType.CommercialPartnership:
      case NodifiEnumValuesApplicationType.CommercialSoleTrader:
      case NodifiEnumValuesApplicationType.CommercialTrustCompanyTrustee:
      case NodifiEnumValuesApplicationType.CommercialTrustIndividualTrustee:
        return 'Primary Borrower';
      default:
        return 'Primary Entity';
    }
  }
  if (structure.kind.id === NodifiEnumKindsPart.SpecialPurposeVehicle) {
    return structure.meta.purpose || 'Entity';
  }

  return structure.kind.name;
};

export function getRoleTreeNodes(
  structure: App.ApplicationForms.RoleTree.Data.Responses.NodeData,
  type: string
): Node<NodeData>[] {
  let nodes: Node<NodeData>[] = [
    {
      id: structure.id,
      position: { x: 0, y: 0 },
      type,
      data: {
        meta: structure.meta,
        nodeId: structure.id,
        kindName: structure.entity.kind.name,
        entityName: structure.entity.name,
        kindId: structure.entity.kind.id,
        partKindName: getPartKindName(structure),
        partKindId: structure.kind.id,
        abn: 'abn' in structure.entity ? structure.entity.abn : undefined,
        acn: 'acn' in structure.entity ? structure.entity.acn : undefined,
        mobileNumber: 'phone' in structure.entity ? structure.entity.phone : undefined,
        email: 'email' in structure.entity ? structure.entity.email : undefined,
        privacyStatus: 'privacyStatus' in structure.entity ? structure.entity.privacyStatus : undefined,
        factFindStatus: 'factFindStatus' in structure.entity ? structure.entity.factFindStatus : undefined,
      },
      draggable: false,
    },
  ];

  if (structure.children) {
    structure.children.forEach((child) => {
      nodes = [...nodes, ...getRoleTreeNodes(child, type)];
    });
  }

  return nodes;
}

export function createNodeEdges(structure: App.ApplicationForms.RoleTree.Data.Responses.NodeData): Edge[] {
  let edges: Edge[] = [];

  if (structure.children) {
    structure.children.forEach((child, idx) => {
      edges.push({
        id: `edge-${structure.id}-${idx}`,
        type: 'step',
        source: structure.id,
        sourceHandle: 'b',
        target: child.id,
      });

      edges = [...edges, ...createNodeEdges(child)];
    });
  }

  return edges;
}

export function getNodeTitle(structure: App.ApplicationForms.RoleTree.Data.Responses.NodeData) {
  if (structure.kind.id === NodifiEnumKindsPart.SpecialPurposeVehicle) {
    return (
      structure.meta.purpose ||
      (structure.entity.kind.id === NodifiEnumKindsPerson.Individual ? 'Individual' : 'Special Purpose Vehicle')
    );
  }

  return 'Primary Entity';
}
