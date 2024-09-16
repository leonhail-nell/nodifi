import { Node } from '@/components';
import { NodeData } from '@/types';
import { NodifiEnumKindsPart } from '@/types/enums';
import { useCallback } from 'react';
import { Handle, HandleType, NodeProps, Position } from 'reactflow';

export const ReadOnlyNode = (props: NodeProps<NodeData>) => {
  const { data } = props;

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
      primary={isPrimaryBorrower}
      renderTopHandle={<Handle {...handleProps('target', Position.Top)} />}
      renderBottomHandle={<Handle {...handleProps('source', Position.Bottom)} />}
      hideDeleteAction
      showPrivacyFactFindStatus
    />
  );
};
