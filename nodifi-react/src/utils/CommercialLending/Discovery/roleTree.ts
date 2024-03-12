import { NodeData, PartData } from '@/types';
import dagre from 'dagre';
import { Edge, Node, Position } from 'reactflow';
import 'reactflow/dist/style.css';

const dagreGraph = new dagre.graphlib.Graph();
dagreGraph.setDefaultEdgeLabel(() => ({}));

export const NODE_WIDTH = 280;
export const NODE_HEIGHT = 130;

export const getLayoutedElements = ({ nodes, edges }: { nodes: Node<NodeData>[]; edges: Edge[] }) => {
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

export function getNodesAndEdgesFromStructure(structure: PartData): { nodes: Node<NodeData>[]; edges: Edge[] } {
  return getLayoutedElements({ nodes: getRoleTreeNodes(structure), edges: createNodeEdges(structure) });
}

export function getRoleTreeNodes(structure: PartData | Omit<PartData, 'name' | 'type'>): Node<NodeData>[] {
  let nodes: Node<NodeData>[] = [
    {
      id: structure.id,
      position: { x: 0, y: 0 },
      type: 'roleTreeNode',
      data: {
        primaryBorrower: false,
        nodeId: structure.id,
        kindName: structure.entity.kind.name,
        kindId: structure.entity.kind.id,
        partKindName: structure.kind.name,
        partKindId: structure.kind.id,
        abn: '123 456 789 11',
        acn: '123 456 789 11',
        mobileNumber: '0400 000 000',
        email: 'email@name.com',
      },
      draggable: false,
    },
  ];

  if (structure.children) {
    structure.children.forEach((child) => {
      nodes = [...nodes, ...getRoleTreeNodes(child)];
    });
  }

  return nodes;
}

export function createNodeEdges(structure: PartData | Omit<PartData, 'name' | 'type'>): Edge[] {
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
