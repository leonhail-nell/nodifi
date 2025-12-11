import Analytics from '@mui/icons-material/Analytics';
import AttachMoney from '@mui/icons-material/AttachMoney';
import Settings from '@mui/icons-material/Settings';
import { Button, Stack, Typography } from '@mui/material';
import { NodifiEnumKindsPart } from '@nodifi/types';
import { useCallback, useState } from 'react';
import { Link, useNavigate, useParams, useRevalidator } from 'react-router';
import { Modal } from '../../../../constants';
import { useDeleteNode, useModal } from '../../../../hooks';
import { useNotifications } from '../../../../providers/NotificationsProvider';
import { NodeData } from '../../../../types';
import { DeleteDialog } from '../../../common/DeleteDialog.component';
import { Node } from '../../../common/Node.component';
import { PageLoader } from '../../../common/Page/PageLoader';
import { ConfigureSummarisedFinancialsDrawer } from './ConfigureSummarisedFinancialsDrawer.component';
import { EditConsolidatedGroupNameDialog } from './EditConsolidatedGroupNameDialog.component';

interface ConsolidatedGroupOverviewProps {
  consolidatedGroupName: string;
  data: App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData;
  onSuccessDeleteNode?: () => void;
}

export const ConsolidatedGroupOverview = ({
  consolidatedGroupName,
  data,
  onSuccessDeleteNode,
}: ConsolidatedGroupOverviewProps) => {
  const [openConfigureSummarisedFinancials] = useModal(Modal.ConfigureSummarisedFinancials);
  const [, closeEditConsolidatedGroupName, EditConsolidatedGroupNameIsOpen] = useModal(
    Modal.EditConsolidatedGroupNameDialog
  );
  const [openNodeDeleteDialog, closeNodeDeleteDialog, NodeDeleteIsOpen] = useModal(Modal.NodeDeleteDialog);
  const [selectedNode, setSelectedNode] = useState<NodeData>();
  const { application } = useParams();
  const { mutate: deleteNode } = useDeleteNode();
  const { revalidate } = useRevalidator();
  const { addNotification } = useNotifications();
  const navigate = useNavigate();

  const handleCloseDialog = useCallback(() => {
    setSelectedNode(undefined);
    closeNodeDeleteDialog();
  }, [closeNodeDeleteDialog, setSelectedNode]);

  const handleDeleteNode = useCallback(() => {
    deleteNode(
      { application, node: selectedNode?.nodeId },
      {
        onSuccess: () => {
          setSelectedNode(undefined);
          revalidate();
          onSuccessDeleteNode?.();
          closeNodeDeleteDialog();
        },
        onError: () =>
          addNotification({
            title: 'Failed to delete node',
            severity: 'error',
          }),
      }
    );
  }, [
    deleteNode,
    addNotification,
    setSelectedNode,
    revalidate,
    onSuccessDeleteNode,
    application,
    selectedNode,
    closeNodeDeleteDialog,
  ]);

  const getPartKindName = useCallback((structure: App.ApplicationForms.RoleTree.Data.Responses.NodeData) => {
    switch (structure.kind.id) {
      case NodifiEnumKindsPart.Applicant:
        return 'Primary Entity';
      case NodifiEnumKindsPart.SpecialPurposeVehicle:
        return structure.meta.purpose || 'Entity';
      default:
        return structure.kind.name;
    }
  }, []);

  if (!data) {
    return <PageLoader isLoading={true} />;
  }

  return (
    <Stack spacing={2}>
      <Typography variant="h3">Primary Entity and Additional Entities</Typography>

      <Stack direction={'row'} spacing={2} marginBottom={2} flexWrap={'wrap'}>
        {data?.structures.map((structure, idx) => (
          <Node
            key={structure.id}
            onClickDelete={(node) => {
              setSelectedNode(node);
              openNodeDeleteDialog();
            }}
            onClick={() => navigate(`../${structure.id}`)}
            fixedWidth
            primary={structure.kind.id === NodifiEnumKindsPart.Applicant}
            hideDeleteAction={idx === 0 ? true : false}
            data={{
              nodeId: structure.id,
              entityName: structure.entity.name,
              kindName: structure.entity.kind.name,
              kindId: structure.entity.kind.id,
              partKindName: getPartKindName(structure),
              partKindId: structure.kind.id,
              abn: 'abn' in structure.entity ? structure.entity.abn : undefined,
              acn: 'acn' in structure.entity ? structure.entity.acn : undefined,
              mobileNumber: 'phone' in structure.entity ? structure.entity.phone : undefined,
              email: 'email' in structure.entity ? structure.entity.email : undefined,
            }}
          />
        ))}
      </Stack>

      <Typography variant="h3">Summarised Financials</Typography>

      <Stack direction={'row'} spacing={3}>
        {data.financialScorecardId && (
          <>
            <Link to={'./financial-data'}>
              <Button
                color={'inherit'}
                variant="contained"
                startIcon={<AttachMoney />}
                sx={{ minWidth: 280, justifyContent: 'start' }}
              >
                Financials
              </Button>
            </Link>

            <Link to={'./financial-analysis'}>
              <Button
                color={'inherit'}
                variant={'contained'}
                startIcon={<Analytics />}
                sx={{ minWidth: 280, justifyContent: 'start' }}
              >
                Financial Analysis
              </Button>
            </Link>
          </>
        )}

        <Button
          color={'inherit'}
          variant={'light'}
          startIcon={<Settings />}
          sx={{ minWidth: 280, justifyContent: 'start' }}
          onClick={openConfigureSummarisedFinancials}
        >
          Configure Summarised Financials
        </Button>
      </Stack>

      <DeleteDialog
        onDelete={handleDeleteNode}
        onClose={handleCloseDialog}
        onCancel={handleCloseDialog}
        open={NodeDeleteIsOpen}
        title={'Delete Node?'}
      >
        <Stack spacing={2}>
          <Typography>
            Are you sure you want to delete {selectedNode?.entityName} from the structure? Any child nodes will also be
            unlinked from the tree.
          </Typography>

          <Typography>
            This action cannot be undone, however the entity details are not deleted and can be re-added under the
            select existing option when adding an entity.
          </Typography>
        </Stack>
      </DeleteDialog>

      <EditConsolidatedGroupNameDialog
        open={EditConsolidatedGroupNameIsOpen}
        title={consolidatedGroupName}
        name={consolidatedGroupName}
        onClose={closeEditConsolidatedGroupName}
      />

      <ConfigureSummarisedFinancialsDrawer />
    </Stack>
  );
};
