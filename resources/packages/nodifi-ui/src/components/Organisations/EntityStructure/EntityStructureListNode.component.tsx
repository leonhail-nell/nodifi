import BusinessIcon from '@mui/icons-material/Business';
import ChevronRight from '@mui/icons-material/ChevronRight';
import Delete from '@mui/icons-material/Delete';
import PersonOutlined from '@mui/icons-material/PersonOutlined';
import { Box, IconButton, List, ListItem, Stack, Theme, Typography } from '@mui/material';
import {
  CrmEnumsEntityType,
  EnumsTrustType,
  KeyOfNodifiEnumKindsBusiness,
  NodifiEnumKindsBusiness,
  TypeOfEnumsTrustType,
} from '@nodifi/types';
import { memo, ReactNode, useCallback, useMemo, useState } from 'react';
import { EntityStructureListViewVariant } from '../../../constants';
import { EntityStructureNodeMenuData, TypeOfEntityStructureListViewVariant } from '../../../types';
import { ActionsMenu } from '../../common/ActionsMenu.component';
import { DeleteDialog } from '../../common/DeleteDialog.component';
import { CrmAddEntityDrawerContainer } from '../CrmAddEntityDrawerContainer.component';
import { EntityStructureNodeControl } from './EntityStructureNodeControl.component';

interface EntityStructureListNodeProps {
  node: App.Crm.Data.Responses.TreeData;
  depth: number;
  index: number;
  hasSiblings: boolean;
  isReadOnly: boolean;
  disableRemove?: boolean;
  variant?: TypeOfEntityStructureListViewVariant;
  renderChildren: (children: App.Crm.Data.Responses.TreeData[]) => ReactNode;
  handleNodeClick: () => void;
  handleOnDeleteNode: () => void;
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

export const EntityStructureListNode = ({
  node,
  depth,
  index,
  hasSiblings,
  isReadOnly,
  disableRemove = false,
  variant = EntityStructureListViewVariant.Structure,
  renderChildren,
  handleNodeClick,
  handleOnDeleteNode,
}: EntityStructureListNodeProps) => {
  const [openAddEntityDrawer, setOpenAddEntityDrawer] = useState(false);
  const [addEntityData, setAddEntityData] = useState<EntityStructureNodeMenuData | null>(null);
  const isRootNode = useMemo(() => depth === 0, [depth]);
  const isPersonEntity = useMemo(() => node.entityType === CrmEnumsEntityType.Individual, [node]);
  const [openDeleteDialog, setOpenDeleteDialog] = useState(false);
  const isStructure = useMemo(() => variant === EntityStructureListViewVariant.Structure, [variant]);

  const onDeleteNode = useCallback(() => {
    handleOnDeleteNode();
    setOpenDeleteDialog(false);
  }, [handleOnDeleteNode]);

  const isTrustType = useMemo(() => {
    return Object.values(EnumsTrustType).includes(node.subtitles.at(0) as TypeOfEnumsTrustType);
  }, [node.subtitles]);

  const businessType = useMemo(
    () =>
      isTrustType
        ? NodifiEnumKindsBusiness.Trust
        : NodifiEnumKindsBusiness[node.subtitles.at(0) as Exclude<KeyOfNodifiEnumKindsBusiness, 'Business'>],
    [node.subtitles, isTrustType]
  );

  const hasNodeControls = useMemo(
    () =>
      node.entityType === CrmEnumsEntityType.Organisation
        ? businessType === NodifiEnumKindsBusiness.Trust ||
          businessType === NodifiEnumKindsBusiness.Company ||
          businessType === NodifiEnumKindsBusiness.Partnership
        : false,
    [node, businessType]
  );

  const handleOnSelect = useCallback(
    (data: EntityStructureNodeMenuData) => {
      setAddEntityData(data);
      setOpenAddEntityDrawer(true);
    },
    [setAddEntityData, setOpenAddEntityDrawer]
  );

  const handleClose = useCallback(() => {
    setOpenAddEntityDrawer(false);
    setAddEntityData(null);
  }, [setOpenAddEntityDrawer, setAddEntityData]);

  const marginTop = useMemo(() => {
    if (index === 0 && depth === 0) {
      return 0;
    }

    return isStructure ? 2 : 1;
  }, [index, depth, isStructure]);

  const marginBottom = useMemo(() => {
    if (hasSiblings) {
      return isStructure ? 2 : 1;
    }

    return 0;
  }, [hasSiblings, isStructure]);

  return (
    <>
      {isStructure && (
        <DeleteDialog
          onDelete={onDeleteNode}
          onClose={() => setOpenDeleteDialog(false)}
          onCancel={() => setOpenDeleteDialog(false)}
          open={openDeleteDialog}
          title={'Delete Node?'}
        >
          <Stack spacing={2}>
            <Typography>
              Are you sure you want to delete {node.title} from the structure? Any child nodes will also be unlinked
              from the tree.
            </Typography>

            <Typography>
              This action cannot be undone, however the entity details are not deleted and can be re-added under the
              select existing option when adding an entity.
            </Typography>
          </Stack>
        </DeleteDialog>
      )}

      {isStructure && (
        <CrmAddEntityDrawerContainer
          open={openAddEntityDrawer}
          onClose={handleClose}
          title={`Add ${addEntityData?.label}`}
          kind={addEntityData?.kind}
          type={addEntityData?.type}
          nodeData={node}
        />
      )}

      <ListItem
        id={`node-${depth}`}
        disablePadding
        sx={{
          position: 'relative',
          display: 'block',
          marginTop: marginTop,
          marginBottom: marginBottom,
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
                border: '2px solid',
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
                  <Stack flex={1}>
                    <Stack direction={'row'} alignItems={'center'} flexWrap={'wrap'} columnGap={2}>
                      {node.titlePrefix && (
                        <Typography variant={'small'} color={'textSecondary'} fontWeight={600}>
                          {node.titlePrefix}
                        </Typography>
                      )}
                      <Typography variant={'body2'}>{node.title}</Typography>
                      <Typography variant={'small'} color={'textSecondary'} fontWeight={600}>
                        {node.titleSuffix}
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
                      {node.subtitles.join(' • ')}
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
                      ...(disableRemove
                        ? []
                        : [
                            {
                              title: 'Remove',
                              onClick: handleOnDeleteNode,
                            },
                          ]),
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
                {hasNodeControls && (
                  <EntityStructureNodeControl onSelect={handleOnSelect} businessType={businessType} />
                )}

                {!isRootNode && (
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
