import { Stack, Typography } from '@mui/material';
import { NodifiEnumKindsBusiness, NodifiEnumKindsPart } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { useNavigate, useRevalidator } from 'react-router';
import { Handle, HandleType, NodeProps, Position } from 'reactflow';
import { useDeleteNode, useValidatedParams } from '../../../../hooks';
import { useNotifications, useRoleTreeDrawerActions } from '../../../../providers';
import { NodeData } from '../../../../types';
import { DeleteDialog } from '../../../common/DeleteDialog.component';
import { Node } from '../../../common/Node.component';
import { NodeControl } from './NodeControl.component';

export const RoleTreeNode = (props: NodeProps<NodeData>) => {
  const [open, setOpen] = useState(false);
  const deleteNode = useDeleteNode();
  const { application } = useValidatedParams('application');
  const notifications = useNotifications();
  const revalidator = useRevalidator();
  const navigate = useNavigate();
  const { onAddPerson, onAddBusiness } = useRoleTreeDrawerActions();

  const handleProps = useCallback((type: HandleType, position: Position) => {
    return {
      type,
      position,
      isConnectable: false,
      style: { background: 'none', border: 'none' },
    };
  }, []);

  const isPrimaryBorrower = useMemo(
    () => props.data.partKindId === NodifiEnumKindsPart.Applicant,
    [props.data.partKindId]
  );
  const isSpv = useMemo(
    () => props.data.partKindId === NodifiEnumKindsPart.SpecialPurposeVehicle,
    [props.data.partKindId]
  );
  const isGuarantor = useMemo(() => props.data.partKindId === NodifiEnumKindsPart.Guarantor, [props.data.partKindId]);

  const hideDeleteAction = useMemo(
    () => isPrimaryBorrower || isSpv || isGuarantor,
    [isPrimaryBorrower, isSpv, isGuarantor]
  );

  return (
    <>
      <DeleteDialog
        onDelete={() => {
          deleteNode.mutate(
            { application, node: props.data.nodeId },
            {
              onSuccess: () => {
                setOpen(false);
                revalidator.revalidate();
              },
              onError: () => notifications.addNotification({ title: 'Error deleting node', severity: 'error' }),
            }
          );
        }}
        isLoading={deleteNode.isPending}
        onClose={() => setOpen(false)}
        onCancel={() => setOpen(false)}
        open={open}
        title={'Delete Node?'}
      >
        <Stack spacing={2}>
          <Typography>
            Are you sure you want to delete {props.data.entityName} from the structure? Any child nodes will also be
            unlinked from the tree.
          </Typography>
        </Stack>
      </DeleteDialog>

      <Node
        {...props}
        roleTreeNode
        onClick={() => navigate(`${props.data.nodeId}/details`)}
        onClickDelete={() => {
          setOpen(true);
        }}
        primary={isPrimaryBorrower}
        hideDeleteAction={hideDeleteAction}
        renderTopHandle={<Handle {...handleProps('target', Position.Top)} />}
        renderBottomHandle={<Handle {...handleProps('source', Position.Bottom)} />}
        renderControl={
          (props.data.kindId === NodifiEnumKindsBusiness.Trust ||
            props.data.kindId === NodifiEnumKindsBusiness.Company ||
            props.data.kindId === NodifiEnumKindsBusiness.Partnership) && (
            <NodeControl
              type={props.data.kindId}
              sx={{
                position: 'absolute',
                left: '50%',
                transform: 'translateX(-50%)',
                bottom: -42,
              }}
              onSelectIndividual={(kindId) => onAddPerson(props.data.nodeId, kindId)}
              onSelectBusiness={(kindId) => onAddBusiness(props.data.nodeId, kindId)}
            />
          )
        }
      />
    </>
  );
};
