import LanOutlined from '@mui/icons-material/LanOutlined';
import TableRowsIcon from '@mui/icons-material/TableRows';
import { List, Stack, ToggleButton, ToggleButtonGroup } from '@mui/material';
import { useCallback } from 'react';
import { useRoleTreeViewModeContext } from '../../../providers';
import { EntityStructureListNode } from './EntityStructureListNode.component';

interface EntityStructureListProps {
  data: App.Crm.Organisations.Data.Responses.TreeData;
  isReadOnly?: boolean;
  handleNodeClick?: (node: App.Crm.Organisations.Data.Responses.TreeData) => void;
  handleNodeDelete?: (node: App.Crm.Organisations.Data.Responses.TreeData) => void;
}

export const EntityStructureList = ({
  data,
  isReadOnly = false,
  handleNodeClick,
  handleNodeDelete,
}: EntityStructureListProps) => {
  const { setViewMode } = useRoleTreeViewModeContext();

  const renderTreeNodes = useCallback(
    (nodes: App.Crm.Organisations.Data.Responses.TreeData[], depth = 0): React.ReactElement[] => {
      return nodes.map((node, index) => (
        <EntityStructureListNode
          key={node.nodeId}
          node={node}
          depth={depth}
          hasSiblings={nodes.length > 1 && index < nodes.length - 1}
          handleNodeClick={() => handleNodeClick?.(node)}
          handleOnDeleteNode={() => handleNodeDelete?.(node)}
          renderChildren={(children) => renderTreeNodes(children, depth + 1)}
          isReadOnly={isReadOnly}
        />
      ));
    },
    [handleNodeClick, handleNodeDelete, isReadOnly]
  );

  return (
    <Stack spacing={2} alignItems={'center'}>
      <ToggleButtonGroup
        exclusive
        sx={{
          display: { xs: 'flex', md: 'none' },
          alignSelf: 'flex-end',
        }}
      >
        <ToggleButton value={'tree'} onClick={() => setViewMode('tree')}>
          <LanOutlined />
        </ToggleButton>
        <ToggleButton value={'table'} selected>
          <TableRowsIcon />
        </ToggleButton>
      </ToggleButtonGroup>

      <Stack width={'100%'}>
        <List disablePadding>{renderTreeNodes([data])}</List>
      </Stack>
    </Stack>
  );
};
