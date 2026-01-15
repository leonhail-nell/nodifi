import { Box } from '@mui/material';
import { getNodesAndEdgesFromEntityStructure } from '@nodifi/utils';
import { useEffect } from 'react';
import ReactFlow, { Controls, NodeTypes, useEdgesState, useNodesState, useReactFlow } from 'reactflow';
import 'reactflow/dist/style.css';
import { useWindowSize } from '../../../hooks';
import { EntityStructureTreeNode } from './EntityStructureTreeNode.component';

type EntityStructureNodeTypes = 'defaultNode' | 'readOnlyNode';

interface EntityStructureProps {
  data?: App.Crm.Organisations.Data.Responses.TreeData;
  type?: EntityStructureNodeTypes;
}

const nodeTypes: NodeTypes = {
  defaultNode: EntityStructureTreeNode,
};

export const EntityStructure = ({ data, type = 'defaultNode' }: EntityStructureProps) => {
  const { fitView } = useReactFlow();
  const windowSize = useWindowSize();
  const [nodes, setNodes, onNodesChange] = useNodesState([]);
  const [edges, setEdges, onEdgesChange] = useEdgesState([]);

  useEffect(() => {
    fitView();
  }, [windowSize, fitView]);

  useEffect(() => {
    if (data) {
      const { nodes, edges } = getNodesAndEdgesFromEntityStructure(data, type);

      setNodes(nodes);
      setEdges(edges);

      const fitViewTimeout = setTimeout(fitView, 25);

      return () => clearTimeout(fitViewTimeout);
    }
  }, [data, setEdges, setNodes, fitView, type]);

  return (
    <Box
      sx={{
        padding: 0,
        width: '100%',
        height: '100%',
        display: 'flex',
        justifyContent: 'center',
        alignItems: 'center',
      }}
    >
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
    </Box>
  );
};
