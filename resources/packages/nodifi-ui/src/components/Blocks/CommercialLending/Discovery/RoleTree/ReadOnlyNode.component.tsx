import { Node } from '@/components';
import { NodeData } from '@/types';
import { NodifiEnumKindsPart } from '@/types/enums';
import { useCallback } from 'react';
import { useNavigate } from 'react-router-dom';
import { Handle, HandleType, NodeProps, Position } from 'reactflow';

export const ReadOnlyNode = (props: NodeProps<NodeData>) => {
  const { data } = props;
  const navigate = useNavigate();

  const handleProps = useCallback((type: HandleType, position: Position) => {
    return {
      type,
      position,
      isConnectable: false,
      style: { background: 'none', border: 'none' },
    };
  }, []);

  const isPrimaryBorrower = data.partKindId === NodifiEnumKindsPart.Applicant;

  return (
    <Node
      {...props}
      roleTreeNode
      onClick={() => navigate(`${props.data.nodeId}/details`)}
      primary={isPrimaryBorrower}
      renderTopHandle={<Handle {...handleProps('target', Position.Top)} />}
      renderBottomHandle={<Handle {...handleProps('source', Position.Bottom)} />}
      hideDeleteAction
      showPrivacyFactFindStatus
    />
  );
};
