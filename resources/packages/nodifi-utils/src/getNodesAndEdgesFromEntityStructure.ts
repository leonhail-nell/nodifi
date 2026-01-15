import { TypeOfCrmEnumEntityType } from '@nodifi/types';
import dagre from 'dagre';
import { Edge, Node, Position } from 'reactflow';
import 'reactflow/dist/style.css';

const NODE_WIDTH = 280;
const NODE_HEIGHT = 130;

type EntityStructureNodeData = {
  nodeId: string;
  edgeId?: string;
  entityType: TypeOfCrmEnumEntityType;
  title: string;
  titleSuffix?: string;
  titlePrefix?: string;
  subtitles: string[];
};

const getLayouteElements = ({ nodes, edges }: { nodes: Node<EntityStructureNodeData>[]; edges: Edge[] }) => {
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

export function getNodesAndEdgesFromEntityStructure(
  structure: App.Crm.Organisations.Data.Responses.TreeData,
  type: string
): {
  nodes: Node<EntityStructureNodeData>[];
  edges: Edge[];
} {
  return getLayouteElements({
    nodes: getRoleTreeNodes(structure, type),
    edges: createNodeEdges(structure),
  });
}

function getRoleTreeNodes(
  structure: App.Crm.Organisations.Data.Responses.TreeData,
  type: string
): Node<EntityStructureNodeData>[] {
  let nodes: Node<EntityStructureNodeData>[] = [
    {
      id: structure.nodeId,
      position: { x: 0, y: 0 },
      type,
      data: {
        nodeId: structure.nodeId,
        edgeId: structure.edgeId,
        entityType: structure.entityType,
        title: structure.title,
        titleSuffix: structure.titleSuffix,
        titlePrefix: structure.titlePrefix,
        subtitles: structure.subtitles,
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

function createNodeEdges(structure: App.Crm.Organisations.Data.Responses.TreeData): Edge[] {
  let edges: Edge[] = [];

  if (structure.children) {
    structure.children.forEach((child, idx) => {
      edges.push({
        id: `edge-${structure.nodeId}-${idx}`,
        type: 'step',
        source: structure.nodeId,
        sourceHandle: 'b',
        target: child.nodeId,
      });

      edges = [...edges, ...createNodeEdges(child)];
    });
  }

  return edges;
}
