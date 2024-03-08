import { PartData } from '@/types';
import { getNodesAndEdgesFromStructure } from '@/utils';
import { useEffect } from 'react';
import ReactFlow, { Controls, NodeTypes, useEdgesState, useNodesState, useReactFlow } from 'reactflow';
import 'reactflow/dist/style.css';
import { RoleTreeNode } from './RoleTreeNode.component';

const nodeTypes: NodeTypes = {
  corporateNode: RoleTreeNode,
};

export const RoleTree = ({ data }: { data?: PartData }) => {
  const test = useReactFlow();
  const [nodes, setNodes, onNodesChange] = useNodesState([]);
  const [edges, setEdges, onEdgesChange] = useEdgesState([]);

  useEffect(() => {
    if (data) {
      const { nodes, edges } = getNodesAndEdgesFromStructure(data);

      // TODO: Remove when we get data from backend
      nodes[0]!.data.primaryBorrower = true;

      setNodes(nodes);
      setEdges(edges);
    }
  }, [data, setEdges, setNodes, test]);

  return (
    <ReactFlow
      nodes={nodes}
      edges={edges}
      onNodesChange={onNodesChange}
      onEdgesChange={onEdgesChange}
      nodeTypes={nodeTypes}
      maxZoom={0.8}
      fitView
      proOptions={{ hideAttribution: true }}
      fitViewOptions={{ padding: 0.2 }}
    >
      <Controls position={'bottom-right'} />
    </ReactFlow>
  );
};
