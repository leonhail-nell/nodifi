import { useWindowSize } from '@/hooks';
import { getNodesAndEdgesFromStructure } from '@/utils';
import { useEffect } from 'react';
import ReactFlow, { Controls, NodeTypes, useEdgesState, useNodesState, useReactFlow } from 'reactflow';
import 'reactflow/dist/style.css';
import { RoleTreeNode } from './RoleTreeNode.component';

interface RoleTreeProps {
  data?: App.ApplicationForms.RoleTree.Data.Responses.NodeData;
}

const nodeTypes: NodeTypes = {
  roleTreeNode: RoleTreeNode,
};

export const RoleTree = ({ data }: RoleTreeProps) => {
  const { fitView } = useReactFlow();
  const windowSize = useWindowSize();
  const [nodes, setNodes, onNodesChange] = useNodesState([]);
  const [edges, setEdges, onEdgesChange] = useEdgesState([]);

  useEffect(() => {
    fitView();
  }, [windowSize, fitView]);

  useEffect(() => {
    if (data) {
      const { nodes, edges } = getNodesAndEdgesFromStructure(data);

      setNodes(nodes);
      setEdges(edges);

      const fitViewTimeout = setTimeout(fitView, 25);

      return () => clearTimeout(fitViewTimeout);
    }
  }, [data, setEdges, setNodes, fitView]);

  return (
    <ReactFlow
      nodes={nodes}
      edges={edges}
      onNodesChange={onNodesChange}
      onEdgesChange={onEdgesChange}
      nodeTypes={nodeTypes}
      maxZoom={0.95}
      fitView
      proOptions={{ hideAttribution: true }}
      fitViewOptions={{ padding: 0.1 }}
    >
      <Controls position={'bottom-right'} />
    </ReactFlow>
  );
};
