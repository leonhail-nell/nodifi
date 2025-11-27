import EditOutlined from '@mui/icons-material/EditOutlined';
import Shuffle from '@mui/icons-material/Shuffle';
import { Box, IconButton, Stack, Tooltip, Typography } from '@mui/material';
import { NodifiEnumKindsPart } from '@nodifi/types';
import { getNodeTitle } from '@nodifi/utils';
import { useCallback, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router';
import { ReactFlowProvider } from 'reactflow';
import 'reactflow/dist/style.css';
import { Modal } from '../../../constants';
import { useDeleteNode, useModal } from '../../../hooks';
import { useNotifications } from '../../../providers';
import { EditSpvDialog } from '../../Blocks/CommercialLending/Discovery/EditSpvDialog.component';
import { RoleTree as RoleTreeBlock } from '../../Blocks/CommercialLending/Discovery/RoleTree.component';
import { EntitySearchDrawer } from '../../Blocks/CommercialLending/Enquiry/EntitySearchDrawer.component';
import { EditGuarantorDialog } from '../../Blocks/EditGuarantorDialog.component';
import { DeleteDialog } from '../../common/DeleteDialog.component';

type RoleTreeFlowProps = {
  allowDeleteNode?: boolean;
  data: App.ApplicationForms.RoleTree.Data.Responses.NodeData;
  isCustomerAccessDisabled?: boolean;
};

export const RoleTreeFlow = ({ allowDeleteNode = true, data, isCustomerAccessDisabled = false }: RoleTreeFlowProps) => {
  const { application } = useParams();
  const notifications = useNotifications();
  const deleteNode = useDeleteNode();
  const navigate = useNavigate();
  const [open] = useModal(Modal.ExistingEntitiesDrawer);
  const [openGuarantorUpdateDialog, closeGuarantorUpdateDialog, isGuarantorDialogOpen] = useModal(
    Modal.GuarantorUpdateDialog
  );

  const activeNodeType = useMemo(
    () => (isCustomerAccessDisabled ? 'customerReadOnlyNode' : 'roleTreeNode'),
    [isCustomerAccessDisabled]
  );

  const [openEditSpvDialog, setOpenEditSpvDialog] = useState(false);
  const [openDeleteDialog, setOpenDeleteDialog] = useState(false);

  const title = useMemo(() => (data ? getNodeTitle(data) : ''), [data]);

  const isSpv = data?.kind.id === NodifiEnumKindsPart.SpecialPurposeVehicle;
  const isGuarantor = data?.kind.id === NodifiEnumKindsPart.Guarantor;

  const isEditablePurpose = useMemo(() => {
    return (isSpv || isGuarantor) && !isCustomerAccessDisabled;
  }, [isSpv, isGuarantor, isCustomerAccessDisabled]);

  const handleDelete = useCallback(() => {
    deleteNode.mutate(
      { application, node: data?.id },
      {
        onSuccess: () => {
          setOpenDeleteDialog(false);
          navigate(`../../`);
        },
        onError: () => notifications.addNotification({ title: 'Error deleting structure', severity: 'error' }),
      }
    );
  }, [deleteNode, notifications, application, data, setOpenDeleteDialog, navigate]);

  const handleEditPurpose = useCallback(() => {
    if (!isEditablePurpose) return;

    if (isSpv) {
      setOpenEditSpvDialog(true);
      return;
    }

    openGuarantorUpdateDialog();
  }, [isEditablePurpose, isSpv, openGuarantorUpdateDialog]);

  // Note: ReactFlowProvider needs to be a parent of RoleTree as per: https://reactflow.dev/learn/troubleshooting#001
  return (
    <ReactFlowProvider>
      <EditSpvDialog
        title={'Edit Purpose'}
        purpose={data?.meta.purpose}
        open={openEditSpvDialog}
        onClose={() => setOpenEditSpvDialog(false)}
        onDelete={allowDeleteNode ? () => setOpenDeleteDialog(true) : undefined}
      />
      <EditGuarantorDialog
        title={'Edit Purpose'}
        purpose={data?.meta.purpose}
        open={isGuarantorDialogOpen}
        onClose={closeGuarantorUpdateDialog}
        onDelete={allowDeleteNode ? () => setOpenDeleteDialog(true) : undefined}
      />
      <DeleteDialog
        open={openDeleteDialog}
        title={'Delete Structure?'}
        description="Are you sure you want to delete this entity structure from the application?"
        onDelete={handleDelete}
        onClose={() => setOpenDeleteDialog(false)}
        onCancel={() => setOpenDeleteDialog(false)}
      />

      <EntitySearchDrawer onSuccess={() => navigate('../../')} />

      <Stack direction={'row'} spacing={1} justifyContent={'center'} alignItems={'center'} mt={5}>
        <Typography variant="h6" onClick={handleEditPurpose} sx={{ cursor: isEditablePurpose ? 'pointer' : 'inherit' }}>
          {title}
        </Typography>
        {isEditablePurpose && (
          <IconButton
            data-testid={'editSPVPurposeIcon'}
            color={'info'}
            onClick={handleEditPurpose}
            disabled={isCustomerAccessDisabled}
          >
            <EditOutlined fontSize={'small'} />
          </IconButton>
        )}
        {data?.kind.id === NodifiEnumKindsPart.Applicant && (
          <Tooltip title={'Change Primary Entity'} placement={'top'}>
            <IconButton color={'primary'} onClick={() => open()} disabled={isCustomerAccessDisabled}>
              <Shuffle fontSize={'small'} />
            </IconButton>
          </Tooltip>
        )}
      </Stack>

      <Box
        sx={{
          padding: 0,
          width: '100%',
          height: '100%',
          display: 'flex',
          justifyContent: 'center',
          alignItems: 'center',
        }}
      >
        <RoleTreeBlock data={data} type={activeNodeType} />
      </Box>
    </ReactFlowProvider>
  );
};
