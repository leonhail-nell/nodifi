import Add from '@mui/icons-material/Add';
import BusinessIcon from '@mui/icons-material/Business';
import ChevronRight from '@mui/icons-material/ChevronRight';
import Delete from '@mui/icons-material/Delete';
import Edit from '@mui/icons-material/Edit';
import PersonOutlined from '@mui/icons-material/PersonOutlined';
import Shuffle from '@mui/icons-material/Shuffle';
import { Box, IconButton, List, ListItem, Stack, Theme, Typography } from '@mui/material';
import { NodifiEnumKindsBusiness, NodifiEnumKindsPerson } from '@nodifi/types';
import { memo, ReactNode, useCallback, useMemo, useState } from 'react';
import { Modal, RoleTreeListViewVariant } from '../../constants';
import { useMenu, useModal } from '../../hooks';
import { TypeOfRoleTreeListViewVariant } from '../../types';
import { EditSpvDialog } from '../Blocks/CommercialLending/Discovery/EditSpvDialog.component';
import { NodeMenu } from '../Blocks/CommercialLending/Discovery/NodeMenu.component';
import { ActionsMenu } from './ActionsMenu.component';
import { DeleteDialog } from './DeleteDialog.component';

interface RoleTreeListNodeProps {
  node: App.ApplicationForms.RoleTree.Data.Responses.NodeData;
  depth: number;
  isPrimaryStructure: boolean;
  hasSiblings: boolean;
  isReadOnly: boolean;
  variant?: TypeOfRoleTreeListViewVariant;
  renderChildren: (children: App.ApplicationForms.RoleTree.Data.Responses.NodeData[]) => ReactNode;
  handleNodeClick: () => void;
  handleOnDeleteNode: () => void;
  handleStructureDelete: (structureId: string) => void;
}

const EntityIcon = memo(({ isPersonEntity, isRootNode }: { isPersonEntity: boolean; isRootNode: boolean }) => {
  const backgroundColor = useCallback(
    (theme: Theme) => {
      switch (true) {
        case isPersonEntity:
          return theme.palette.success.lighter;
        case isRootNode:
          return theme.palette.primary.lighter;
        default:
          return theme.palette.info.lighter;
      }
    },
    [isPersonEntity, isRootNode]
  );

  const icon = useMemo(() => {
    switch (true) {
      case isPersonEntity:
        return <PersonOutlined sx={{ color: 'success.main' }} />;
      default:
        return <BusinessIcon sx={{ color: isRootNode ? 'primary.main' : 'info.main' }} />;
    }
  }, [isPersonEntity, isRootNode]);

  return (
    <Box
      sx={(theme) => ({
        minWidth: 40,
        height: 40,
        borderRadius: 1,
        backgroundColor: backgroundColor(theme),
        display: 'flex',
        alignItems: 'center',
        justifyContent: 'center',
      })}
    >
      {icon}
    </Box>
  );
});

export const RoleTreeListNode = ({
  node,
  depth,
  hasSiblings,
  isPrimaryStructure,
  isReadOnly,
  variant = RoleTreeListViewVariant.Structure,
  renderChildren,
  handleNodeClick,
  handleOnDeleteNode,
  handleStructureDelete,
}: RoleTreeListNodeProps) => {
  const isRootNode = useMemo(() => depth === 0, [depth]);
  const isPersonEntity = useMemo(() => node.entity.kind.id === NodifiEnumKindsPerson.Individual, [node]);
  const { anchorEl, handleClick, handleClose } = useMenu();
  const [openDeleteDialog, setOpenDeleteDialog] = useState(false);
  const [openEditPurposeDialog, setOpenEditPurposeDialog] = useState(false);
  const [openChangePrimary] = useModal(Modal.ExistingEntitiesDrawer);

  const isStructure = useMemo(() => variant === RoleTreeListViewVariant.Structure, [variant]);

  const onRootNodeChange = useCallback(() => {
    if (isPrimaryStructure) {
      openChangePrimary();
      return;
    }

    setOpenEditPurposeDialog(true);
  }, [isPrimaryStructure, openChangePrimary]);

  const onDeleteNode = useCallback(() => {
    handleOnDeleteNode();
    setOpenDeleteDialog(false);
  }, [handleOnDeleteNode]);

  const getAdditionalEntityDetails = useCallback(
    (
      entity:
        | App.ApplicationForms.RoleTree.Data.Responses.PersonEntityData
        | App.ApplicationForms.RoleTree.Data.Responses.BusinessEntityData
    ) => {
      const details = [];
      if (entity.kind.id !== NodifiEnumKindsPerson.Individual) details.push(entity.kind.name);
      if ('phone' in entity && entity.phone) details.push(entity.phone);
      if ('email' in entity && entity.email) details.push(entity.email);
      if ('acn' in entity && entity.acn) details.push(entity.acn);
      if ('abn' in entity && entity.abn) details.push(entity.abn);
      return details.length > 0 ? details.join(' • ') : entity.kind.name;
    },
    []
  );

  return (
    <>
      {!isPrimaryStructure && (
        <EditSpvDialog
          title={'Edit Purpose'}
          purpose={node.meta.purpose}
          open={openEditPurposeDialog}
          spvId={node.id}
          onDelete={() => handleStructureDelete?.(node.id)}
          onClose={() => setOpenEditPurposeDialog(false)}
        />
      )}

      <DeleteDialog
        onDelete={onDeleteNode}
        onClose={() => setOpenDeleteDialog(false)}
        onCancel={() => setOpenDeleteDialog(false)}
        open={openDeleteDialog}
        title={'Delete Node?'}
      >
        <Stack spacing={2}>
          <Typography>
            Are you sure you want to delete {node.entity.name} from the structure? Any child nodes will also be unlinked
            from the tree.
          </Typography>

          <Typography>
            This action cannot be undone, however the entity details are not deleted and can be re-added under the
            select existing option when adding an entity.
          </Typography>
        </Stack>
      </DeleteDialog>

      <ListItem
        id={`node-${depth}`}
        disablePadding
        // Logic for drawing the dashed lines between nodes
        sx={{
          position: 'relative',
          display: 'block',
          marginY: { xs: 1, md: 2 },
          ...(depth > 0 && {
            ':before': {
              content: '""',
              position: 'absolute',
              top: '-73px',
              left: '-12px',
              borderLeft: isStructure ? '1px dashed' : 'none',
              borderBottom: isStructure ? '1px dashed' : 'none',
              borderColor: 'grey.300',
              width: '20px',
              height: '105px',
              zIndex: 1,
            },
          }),
          ...(depth > 0 &&
            hasSiblings && {
              ':after': {
                content: '""',
                position: 'absolute',
                top: '32px',
                left: '-12px',
                borderLeft: isStructure ? '1px dashed' : 'none',
                borderColor: 'grey.300',
                width: '20px',
                height: '100%',
                zIndex: 1,
              },
            }),
        }}
      >
        <Stack direction={'column'}>
          <Stack
            flexGrow={1}
            direction={{ xs: 'column', md: 'row' }}
            alignItems={{ xs: 'stretch', md: 'center' }}
            spacing={{ xs: 0.5, md: 1.5 }}
          >
            <Box
              onClick={isReadOnly ? undefined : handleNodeClick}
              sx={{
                border: '1px solid',
                borderColor: 'divider',
                borderRadius: 1,
                padding: 1,
                flexGrow: 1,
                cursor: 'pointer',
                '&:hover': {
                  backgroundColor: 'grey.50',
                },
                backgroundColor: 'white',
                zIndex: 3,
              }}
            >
              <Stack
                direction={'row'}
                alignItems={'center'}
                justifyContent={'space-between'}
                spacing={1}
                sx={{ zIndex: 3 }}
              >
                <EntityIcon isPersonEntity={isPersonEntity} isRootNode={isRootNode} />

                <Box flex={1} maxWidth={{ xs: 'calc(100% - 100px)' }}>
                  <Stack spacing={0.5} flex={1}>
                    <Stack direction={'row'} alignItems={'center'} flexWrap={'wrap'} columnGap={2}>
                      <Typography variant={'body2'}>{node.entity.name}</Typography>
                      <Typography variant={'small'} color={'textSecondary'} fontWeight={600}>
                        {node.kind.name}
                      </Typography>
                    </Stack>
                    <Typography
                      variant={'small'}
                      color={'textSecondary'}
                      sx={{
                        whiteSpace: 'nowrap',
                        overflow: 'hidden',
                        textOverflow: 'ellipsis',
                      }}
                    >
                      {getAdditionalEntityDetails(node.entity)}
                    </Typography>
                  </Stack>
                </Box>
                {isStructure ? (
                  <ChevronRight sx={{ visibility: isReadOnly ? 'hidden' : 'visible' }} />
                ) : (
                  <ActionsMenu
                    actions={[
                      {
                        title: 'View',
                        onClick: handleNodeClick,
                      },
                      {
                        title: 'Remove',
                        onClick: handleOnDeleteNode,
                      },
                    ]}
                  />
                )}
              </Stack>
            </Box>
            {isStructure && (
              <Stack
                spacing={{ xs: 0.5, md: 1 }}
                direction={'row'}
                alignSelf={{ xs: 'flex-end', md: 'center' }}
                sx={{ zIndex: 3 }}
              >
                <IconButton
                  disabled={isReadOnly}
                  onClick={handleClick}
                  size={'small'}
                  sx={{
                    backgroundColor: 'success.lighter',
                    color: 'success.main',
                    borderRadius: 1,
                    ':hover': {
                      backgroundColor: 'success.main',
                      color: 'common.white',
                    },
                    visibility: isPersonEntity ? 'hidden' : 'visible',
                  }}
                >
                  <Add />
                </IconButton>
                {(node.entity.kind.id === NodifiEnumKindsBusiness.Company ||
                  node.entity.kind.id === NodifiEnumKindsBusiness.Trust ||
                  node.entity.kind.id === NodifiEnumKindsBusiness.Partnership) && (
                  <NodeMenu nodeId={node.id} type={node.entity.kind.id} anchorEl={anchorEl} onClose={handleClose} />
                )}

                {isRootNode ? (
                  <IconButton
                    disabled={isReadOnly}
                    onClick={onRootNodeChange}
                    size={'small'}
                    sx={{
                      backgroundColor: 'info.lighter',
                      color: 'info.main',
                      borderRadius: 1,
                      ':hover': {
                        backgroundColor: 'info.main',
                        color: 'common.white',
                      },
                    }}
                  >
                    {isPrimaryStructure ? <Shuffle /> : <Edit />}
                  </IconButton>
                ) : (
                  <IconButton
                    disabled={isReadOnly}
                    onClick={() => setOpenDeleteDialog(true)}
                    size={'small'}
                    sx={{
                      backgroundColor: 'error.lighter',
                      color: 'error.main',
                      borderRadius: 1,
                      ':hover': {
                        backgroundColor: 'error.main',
                        color: 'common.white',
                      },
                    }}
                  >
                    <Delete />
                  </IconButton>
                )}
              </Stack>
            )}
          </Stack>
        </Stack>

        {node.children && node.children.length > 0 && (
          <List disablePadding sx={{ padding: 'revert', paddingInlineStart: { xs: 2.5, sm: 5 } }}>
            {renderChildren(node.children)}
          </List>
        )}
      </ListItem>
    </>
  );
};
