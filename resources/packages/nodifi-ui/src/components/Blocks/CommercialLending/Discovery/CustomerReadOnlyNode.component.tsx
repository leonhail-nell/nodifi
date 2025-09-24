import { NodifiEnumKindsPart } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { Handle, HandleType, NodeProps, Position } from 'reactflow';
import { NodeData } from '../../../../types';
import { Node } from '../../../common/Node.component';

export const CustomerReadOnlyNode = (props: NodeProps<NodeData>) => {
  const { data } = props;

  const handleProps = useCallback((type: HandleType, position: Position) => {
    return {
      type,
      position,
      isConnectable: false,
      style: { background: 'none', border: 'none' },
    };
  }, []);

  const isPrimaryBorrower = useMemo(() => data.partKindId === NodifiEnumKindsPart.Applicant, [data.partKindId]);

  return (
    <Node
      {...props}
      roleTreeNode
      primary={isPrimaryBorrower}
      renderTopHandle={<Handle {...handleProps('target', Position.Top)} />}
      renderBottomHandle={<Handle {...handleProps('source', Position.Bottom)} />}
      hideDeleteAction
    />
  );
};
