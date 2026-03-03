import LanOutlined from '@mui/icons-material/LanOutlined';
import TableRowsIcon from '@mui/icons-material/TableRows';
import { Button, List, Stack, Tab, Tabs, ToggleButton, ToggleButtonGroup, Typography } from '@mui/material';
import { NodifiEnumKindsPart } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { Link } from 'react-router';
import { Modal } from '../../constants';
import { useCurrentUser, useModal } from '../../hooks';
import { useRoleTreeViewModeContext } from '../../providers';
import { EntityStructurePartKind } from '../../types';
import { AddBusinessToEntityStructureDrawerContainer } from '../Applications/AddBusinessToEntityStructureDrawerContainer.component';
import { AddPersonToEntityStructureDrawerContainer } from '../Applications/AddPersonToEntityStructureDrawerContainer.component';
import { AddStructureMenu } from '../Applications/AddStructureMenu.component';
import { EditSpvDialog } from '../Blocks/CommercialLending/Discovery/EditSpvDialog.component';
import { EditGuarantorDialog } from '../Blocks/EditGuarantorDialog.component';
import { RoleTreeListNode } from './RoleTreeListNode.component';

interface RoleTreeListViewProps {
  roleTree?: App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData;
  currentStructureId?: string;
  isReadOnly?: boolean;
  application?: string;
  partKindId?: EntityStructurePartKind;
  handleChangePrimaryEntity?: () => void;
  handleNodeClick?: (structureId?: string, childId?: string) => void;
  handleNodeDelete?: (childId?: string) => void;
  handleStructureDelete?: (structureId?: string) => void;
}

export const RoleTreeListView = ({
  roleTree,
  currentStructureId,
  isReadOnly = false,
  application = '',
  partKindId,
  handleNodeClick,
  handleNodeDelete,
  handleStructureDelete,
}: RoleTreeListViewProps) => {
  const { setViewMode } = useRoleTreeViewModeContext();
  const { isNewCrm } = useCurrentUser();
  const [editPurposeNode, setEditPurposeNode] = useState<{ id: string; purpose: string } | null>(null);
  const [entityState, setEntityState] = useState<{ parentPartId: string; partKindId: EntityStructurePartKind } | null>(
    null
  );
  const [openPersonDrawer, closePersonDrawer, isPersonDrawerOpen] = useModal(Modal.AddStructureIndividualDrawer);
  const [openBusinessDrawer, closeBusinessDrawer, isBusinessDrawerOpen] = useModal(
    Modal.AddStructureOrganisationDrawer
  );

  const handleAddPerson = useCallback(
    (parentPartId: string, partKindId: EntityStructurePartKind) => {
      setEntityState({ parentPartId, partKindId });
      openPersonDrawer();
    },
    [openPersonDrawer]
  );

  const handleAddBusiness = useCallback(
    (parentPartId: string, partKindId: EntityStructurePartKind) => {
      setEntityState({ parentPartId, partKindId });
      openBusinessDrawer();
    },
    [openBusinessDrawer]
  );

  const handlePersonDrawerClose = useCallback(() => {
    closePersonDrawer();
    setEntityState(null);
  }, [closePersonDrawer]);

  const handleBusinessDrawerClose = useCallback(() => {
    closeBusinessDrawer();
    setEntityState(null);
  }, [closeBusinessDrawer]);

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
          onEditPurpose={() => {
            setEditPurposeNode({ id: node.id, purpose: node.meta.purpose });
          }}
          renderChildren={(children) => renderTreeNodes(children, depth + 1)}
          isReadOnly={isReadOnly}
          onAddPerson={handleAddPerson}
          onAddBusiness={handleAddBusiness}
        />
      ));
    },
    [handleAddBusiness, handleAddPerson, handleNodeClick, handleNodeDelete, isReadOnly]
  );

  if (!roleTree) {
    console.error('No role tree data provided to RoleTreeListView');
    return null;
  }

  return (
    <Stack spacing={2} alignItems={'center'}>
      {partKindId === NodifiEnumKindsPart.SpecialPurposeVehicle && (
        <EditSpvDialog
          title={'Edit Purpose'}
          purpose={editPurposeNode?.purpose ?? ''}
          open={!!editPurposeNode}
          spvId={editPurposeNode?.id}
          onDelete={() => {
            if (!editPurposeNode?.id) {
              return;
            }

            handleStructureDelete?.(editPurposeNode.id);
            setEditPurposeNode(null);
          }}
          onClose={() => setEditPurposeNode(null)}
        />
      )}

      {partKindId === NodifiEnumKindsPart.Guarantor && (
        <EditGuarantorDialog
          title={'Edit Purpose'}
          purpose={editPurposeNode?.purpose ?? ''}
          open={!!editPurposeNode}
          onDelete={() => {
            if (!editPurposeNode?.id) {
              return;
            }

            handleStructureDelete?.(editPurposeNode.id);
            setEditPurposeNode(null);
          }}
          onClose={() => setEditPurposeNode(null)}
        />
      )}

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

            {!isReadOnly && partKindId && (
              <AddStructureMenu label={'Entity'} application={application} partKindId={partKindId} />
            )}
          </Stack>

          <List disablePadding>{renderTreeNodes([currentStructure])}</List>
        </Stack>
      )}
      <Button
        variant={'light'}
        color={'primary'}
        startIcon={<LanOutlined />}
        sx={{ display: { xs: 'none', md: 'inline-flex' } }}
        onClick={() => setViewMode('tree')}
      >
        Show Tree View
      </Button>

      {entityState?.partKindId && (
        <>
          <AddPersonToEntityStructureDrawerContainer
            open={isPersonDrawerOpen}
            onClose={handlePersonDrawerClose}
            application={application}
            parentPartId={entityState?.parentPartId}
            partKindId={entityState.partKindId}
            onSuccess={handlePersonDrawerClose}
            canAccessCrm={isNewCrm}
          />

          <AddBusinessToEntityStructureDrawerContainer
            open={isBusinessDrawerOpen}
            onClose={handleBusinessDrawerClose}
            application={application}
            parentPartId={entityState?.parentPartId}
            partKindId={entityState.partKindId}
            onSuccess={handleBusinessDrawerClose}
            canAccessCrm={isNewCrm}
          />
        </>
      )}
    </Stack>
  );
};
