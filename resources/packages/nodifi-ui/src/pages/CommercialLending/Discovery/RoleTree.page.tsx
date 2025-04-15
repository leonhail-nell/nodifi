import EditOutlined from '@mui/icons-material/EditOutlined';
import Shuffle from '@mui/icons-material/Shuffle';
import { Box, IconButton, Stack, Tooltip, Typography } from '@mui/material';
import { NodifiEnumKindsPart } from '@nodifi/types';
import { Dispatch, SetStateAction, useCallback, useEffect, useMemo, useState } from 'react';
import { useNavigate, useOutletContext, useParams } from 'react-router-dom';
import { ReactFlowProvider } from 'reactflow';
import 'reactflow/dist/style.css';
import {
  DeleteDialog,
  EditSpvDialog,
  EntitySearchDrawer,
  PageLoader,
  RoleTree as RoleTreeBlock,
} from '../../../components';
import { Modal } from '../../../constants';
import { useDeleteNode, useModal, useNode } from '../../../hooks';
import { useNotifications } from '../../../providers';
import { getNodeTitle } from '../../../utils';

type RoleTreeProps = {
  allowDeleteNode?: boolean;
};

export const RoleTree = ({ allowDeleteNode = true }: RoleTreeProps) => {
  const { application, structure } = useParams();
  const notifications = useNotifications();
  const deleteNode = useDeleteNode();
  const navigate = useNavigate();
  const [open] = useModal(Modal.ExistingEntitiesDrawer);

  const [openEditSpvDialog, setOpenEditSpvDialog] = useState(false);
  const [openDeleteDialog, setOpenDeleteDialog] = useState(false);

  const [setCurrentTab] = useOutletContext<[Dispatch<SetStateAction<string | false>>]>();
  const { data } = useNode(application, structure, { useErrorBoundary: true });

  const title = useMemo(() => (data ? getNodeTitle(data) : ''), [data]);

  const isSpv = data?.kind.id === NodifiEnumKindsPart.SpecialPurposeVehicle;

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

  useEffect(() => {
    setCurrentTab(structure || '');
  }, [setCurrentTab, structure]);

  if (!data) {
    return <PageLoader isLoading={true} />;
  }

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
        <Typography
          variant="h6"
          onClick={() => (isSpv ? setOpenEditSpvDialog(true) : undefined)}
          sx={{ cursor: isSpv ? 'pointer' : 'inherit' }}
        >
          {title}
        </Typography>
        {isSpv && (
          <IconButton data-testid={'editSPVPurposeIcon'} color={'info'} onClick={() => setOpenEditSpvDialog(true)}>
            <EditOutlined fontSize={'small'} />
          </IconButton>
        )}
        {data?.kind.id === NodifiEnumKindsPart.Applicant && (
          <Tooltip title={'Change Primary Entity'} placement={'top'}>
            <IconButton color={'primary'} onClick={() => open()}>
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
        <RoleTreeBlock data={data} />
      </Box>
    </ReactFlowProvider>
  );
};
