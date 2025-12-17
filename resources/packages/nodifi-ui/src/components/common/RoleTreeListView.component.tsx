import Add from '@mui/icons-material/Add';
import LanOutlined from '@mui/icons-material/LanOutlined';
import TableRowsIcon from '@mui/icons-material/TableRows';
import { Button, List, Stack, Tab, Tabs, ToggleButton, ToggleButtonGroup, Typography } from '@mui/material';
import { NodifiEnumKindsPart } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { Link } from 'react-router';
import { RoleTreeListViewVariant } from '../../constants';
import { useRoleTreeViewModeContext } from '../../providers';
import { TypeOfRoleTreeListViewVariant } from '../../types';
import { RoleTreeListNode } from './RoleTreeListNode.component';

interface RoleTreeListViewProps {
  roleTree?: App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData;
  currentStructureId?: string;
  createSpvRoute?: string;
  isReadOnly?: boolean;
  variant?: TypeOfRoleTreeListViewVariant;
  handleChangePrimaryEntity?: () => void;
  handleNodeClick?: (structureId?: string, childId?: string) => void;
  handleNodeDelete?: (childId?: string) => void;
  handleStructureDelete?: (structureId?: string) => void;
}

export const RoleTreeListView = ({
  roleTree,
  currentStructureId,
  createSpvRoute = '',
  isReadOnly = false,
  variant = RoleTreeListViewVariant.Structure,
  handleNodeClick,
  handleNodeDelete,
  handleStructureDelete,
}: RoleTreeListViewProps) => {
  const { setViewMode } = useRoleTreeViewModeContext();

  const tabLabel = useCallback((node: App.ApplicationForms.RoleTree.Data.Responses.NodeData, isActive: boolean) => {
    return (
      <Stack direction={'column'} alignItems={'center'}>
        <Typography variant={'body2'} color={isActive ? 'primary.main' : 'textSecondary'}>
          {node.kind.id === NodifiEnumKindsPart.Applicant ? 'Primary Entity' : node.meta.purpose}
        </Typography>
        <Typography color={isActive ? 'primary.main' : 'textSecondary'}>{node.entity.name}</Typography>
      </Stack>
    );
  }, []);

  const currentStructure = useMemo(() => {
    return roleTree?.structures.find((structure) => structure.id === currentStructureId);
  }, [roleTree?.structures, currentStructureId]);

  const renderTreeNodes = useCallback(
    (nodes: App.ApplicationForms.RoleTree.Data.Responses.NodeData[], depth = 0): React.ReactElement[] => {
      return nodes.map((node, index) => (
        <RoleTreeListNode
          key={node.id}
          node={node}
          depth={depth}
          isPrimaryStructure={nodes.at(0)?.kind.id === NodifiEnumKindsPart.Applicant}
          hasSiblings={nodes.length > 1 && index < nodes.length - 1}
          handleNodeClick={() => handleNodeClick?.(node.id)}
          handleOnDeleteNode={() => handleNodeDelete?.(node.id)}
          handleStructureDelete={() => handleStructureDelete?.(node.id)}
          renderChildren={(children) => renderTreeNodes(children, depth + 1)}
          isReadOnly={isReadOnly}
          variant={variant}
        />
      ));
    },
    [handleNodeClick, handleNodeDelete, handleStructureDelete, isReadOnly, variant]
  );

  if (!roleTree) {
    console.error('No role tree data provided to RoleTreeListView');
    return null;
  }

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

      {currentStructure && (
        <Stack width={'100%'}>
          {variant === RoleTreeListViewVariant.Structure && (
            <Stack
              direction={'row'}
              justifyContent={'space-between'}
              sx={{ position: 'relative', borderBottom: 1, borderColor: 'divider', marginX: -2 }}
            >
              <Tabs variant={'scrollable'} scrollButtons={'auto'} value={currentStructureId}>
                {roleTree?.structures?.map((rootStructure, index) => (
                  <Tab
                    id={`${rootStructure.entity.name}-${index}`}
                    key={index}
                    component={Link}
                    to={`../${rootStructure.id}`}
                    sx={{ maxWidth: '250px' }}
                    label={tabLabel(rootStructure, currentStructureId === rootStructure.id)}
                    value={rootStructure.id}
                    preventScrollReset
                    replace
                  />
                ))}
              </Tabs>

              <Stack justifyContent={'center'} alignItems={'center'} marginRight={2}>
                <Button variant={'text'} startIcon={<Add />} disabled={isReadOnly} component={Link} to={createSpvRoute}>
                  Entity
                </Button>
              </Stack>
            </Stack>
          )}

          <List disablePadding>{renderTreeNodes([currentStructure])}</List>
        </Stack>
      )}
      {variant === RoleTreeListViewVariant.Structure && (
        <Button
          variant={'light'}
          color={'primary'}
          startIcon={<LanOutlined />}
          sx={{ display: { xs: 'none', md: 'inline-flex' } }}
          onClick={() => setViewMode('tree')}
        >
          Show Tree View
        </Button>
      )}
    </Stack>
  );
};
