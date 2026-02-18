import { Stack, Typography } from '@mui/material';
import { individuals as individualsPaths } from '@nodifi/paths/shared/individuals.paths';
import { organisations as organisationsPaths } from '@nodifi/paths/shared/organisations.paths';
import {
  CrmEnumsEntityType,
  EnumsTrustType,
  KeyOfNodifiEnumKindsBusiness,
  NodifiEnumKindsBusiness,
  TypeOfEnumsTrustType,
} from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { useNavigate, useRevalidator } from 'react-router';
import { Handle, HandleType, NodeProps, Position } from 'reactflow';
import { useEntityStructureRemoveRelationship, useValidatedParams } from '../../../hooks';
import { useNotifications } from '../../../providers/NotificationsProvider';
import { EntityStructureNodeData, EntityStructureNodeMenuData } from '../../../types';
import { DeleteDialog } from '../../common/DeleteDialog.component';
import { CrmAddEntityDrawerContainer } from '../CrmAddEntityDrawerContainer.component';
import { EntityStructureNode } from './EntityStructureNode.component';
import { EntityStructureNodeControl } from './EntityStructureNodeControl.component';

export const EntityStructureTreeNode = (props: NodeProps<EntityStructureNodeData>) => {
  const { organisation } = useValidatedParams('organisation');
  const [open, setOpen] = useState(false);
  const [openAddEntityDrawer, setOpenAddEntityDrawer] = useState(false);
  const [addEntityData, setAddEntityData] = useState<EntityStructureNodeMenuData | null>(null);
  const removeRelationship = useEntityStructureRemoveRelationship();
  const notifications = useNotifications();
  const revalidator = useRevalidator();
  const navigate = useNavigate();

  const handleProps = useCallback((type: HandleType, position: Position) => {
    return {
      type,
      position,
      isConnectable: false,
      style: { background: 'none', border: 'none' },
    };
  }, []);

  const handleClickNode = useCallback(
    () =>
      props.data.entityType === CrmEnumsEntityType.Individual
        ? navigate(individualsPaths.individuals.individual.home.href(props.data.nodeId))
        : navigate(organisationsPaths.organisations.organisation.home.href(props.data.nodeId)),
    [props.data.entityType, props.data.nodeId, navigate]
  );

  const handleOnSelect = useCallback(
    (data: EntityStructureNodeMenuData) => {
      setAddEntityData(data);
      setOpenAddEntityDrawer(true);
    },
    [setAddEntityData]
  );

  const isTrustType = useMemo(() => {
    return Object.values(EnumsTrustType).includes(props.data.subtitles.at(0) as TypeOfEnumsTrustType);
  }, [props.data.subtitles]);

  const businessType = useMemo(
    () =>
      isTrustType
        ? NodifiEnumKindsBusiness.Trust
        : NodifiEnumKindsBusiness[props.data.subtitles.at(0) as Exclude<KeyOfNodifiEnumKindsBusiness, 'Business'>],
    [props.data.subtitles, isTrustType]
  );

  const hasNodeControls = useMemo(
    () =>
      props.data.entityType === CrmEnumsEntityType.Organisation
        ? businessType === NodifiEnumKindsBusiness.Trust ||
          businessType === NodifiEnumKindsBusiness.Company ||
          businessType === NodifiEnumKindsBusiness.Partnership
        : false,
    [props.data.entityType, businessType]
  );

  return (
    <>
      <DeleteDialog
        onDelete={() => {
          if (!props.data.edgeId) return;

          removeRelationship.mutate(
            { organisation, partId: props.data.edgeId },
            {
              onSuccess: () => {
                setOpen(false);
                revalidator.revalidate();
              },
              onError: () => notifications.addNotification({ title: 'Error removing relationship', severity: 'error' }),
            }
          );
        }}
        isLoading={removeRelationship.isPending}
        onClose={() => setOpen(false)}
        onCancel={() => setOpen(false)}
        open={open}
        title={'Delete Node?'}
      >
        <Stack spacing={2}>
          <Typography>
            Are you sure you want to delete {props.data.title} from the structure? Any child nodes will also be unlinked
            from the tree.
          </Typography>
          <Typography>
            This action cannot be undone, however the entity details are not deleted and can be re-added under the
            select existing option when adding an entity.
          </Typography>
        </Stack>
      </DeleteDialog>

      <CrmAddEntityDrawerContainer
        open={openAddEntityDrawer}
        onClose={() => setOpenAddEntityDrawer(false)}
        title={`Add ${addEntityData?.label}`}
        kind={addEntityData?.kind}
        type={addEntityData?.type}
        nodeData={props.data}
      />

      <EntityStructureNode
        {...props}
        roleTreeNode
        onClick={handleClickNode}
        onClickDelete={() => {
          setOpen(true);
        }}
        renderTopHandle={<Handle {...handleProps('target', Position.Top)} />}
        renderBottomHandle={<Handle {...handleProps('source', Position.Bottom)} />}
        renderControl={
          hasNodeControls && (
            <EntityStructureNodeControl
              onSelect={handleOnSelect}
              businessType={businessType}
              sx={{
                position: 'absolute',
                left: '50%',
                transform: 'translateX(-50%)',
                bottom: -42,
              }}
            />
          )
        }
      />
    </>
  );
};
