import { Stack, Typography } from '@mui/material';
import { NodifiEnumKindsBusiness, NodifiEnumKindsPart } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { useNavigate, useParams, useRevalidator } from 'react-router-dom';
import { Handle, HandleType, NodeProps, Position } from 'reactflow';
import { useDeleteNode } from '../../../../hooks';
import { useNotifications } from '../../../../providers/NotificationsProvider';
import { NodeData } from '../../../../types';
import { DeleteDialog } from '../../../common/DeleteDialog.component';
import { Node } from '../../../common/Node.component';
import { NodeControl } from './NodeControl.component';

export const RoleTreeNode = (props: NodeProps<NodeData>) => {
  const [open, setOpen] = useState(false);
  const deleteNode = useDeleteNode();
  const { application } = useParams();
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

  const isPrimaryBorrower = props.data.partKindId === NodifiEnumKindsPart.Applicant;
  const isSpv = props.data.partKindId === NodifiEnumKindsPart.SpecialPurposeVehicle;
  const isGuarantor = props.data.partKindId === NodifiEnumKindsPart.Guarantor;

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
        isLoading={deleteNode.isLoading}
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

          <Typography>
            This action cannot be undone, however the entity details are not deleted and can be re-added under the
            select existing option when adding an entity.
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
              nodeId={props.data.nodeId}
              type={props.data.kindId}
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
