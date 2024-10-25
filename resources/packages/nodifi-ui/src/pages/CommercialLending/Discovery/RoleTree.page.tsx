import { DeleteDialog, EditSpvDialog, PageLoader, RoleTree as RoleTreeBlock } from '@/components';
import { useDeleteNode, useNode } from '@/hooks';
import { useNotifications } from '@/providers';
import { NodifiEnumKindsPart } from '@/types/enums';
import { Box, Stack, Typography } from '@mui/material';
import { Dispatch, SetStateAction, useCallback, useEffect, useState } from 'react';
import { useNavigate, useOutletContext, useParams } from 'react-router-dom';
import { ReactFlowProvider } from 'reactflow';
import 'reactflow/dist/style.css';

type RoleTreeProps = {
  allowDeleteNode?: boolean;
};

export const RoleTree = ({ allowDeleteNode = true }: RoleTreeProps) => {
  const { application, structure } = useParams();
  const notifications = useNotifications();
  const deleteNode = useDeleteNode();
  const navigate = useNavigate();

  const [open, setOpen] = useState(false);
  const [openDeleteDialog, setOpenDeleteDialog] = useState(false);

  const [setCurrentTab] = useOutletContext<[Dispatch<SetStateAction<string | false>>]>();
  const { data } = useNode(application, structure, { useErrorBoundary: true });

  const title =
    data?.kind.id === NodifiEnumKindsPart.SpecialPurposeVehicle
      ? data.meta.purpose || 'Special Purpose Vehicle'
      : 'Primary Entity';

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
        open={open}
        onClose={() => setOpen(false)}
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

      <Stack textAlign={'center'} mt={5}>
        <Typography
          variant="h6"
          onClick={() => (isSpv ? setOpen(true) : undefined)}
          sx={{ cursor: isSpv ? 'pointer' : 'inherit' }}
        >
          {title}
        </Typography>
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
