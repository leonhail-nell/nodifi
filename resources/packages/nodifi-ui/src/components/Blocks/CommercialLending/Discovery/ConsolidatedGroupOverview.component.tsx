import Analytics from '@mui/icons-material/Analytics';
import AttachMoney from '@mui/icons-material/AttachMoney';
import EditOutlined from '@mui/icons-material/EditOutlined';
import Settings from '@mui/icons-material/Settings';
import { Button, Stack, Typography } from '@mui/material';
import { NodifiEnumKindsPart } from '@nodifi/types';
import { Dispatch, SetStateAction, useCallback, useEffect, useState } from 'react';
import { Link, useNavigate, useOutletContext, useParams, useRevalidator } from 'react-router-dom';
import { Modal } from '../../../../constants';
import { useDeleteNode, useModal } from '../../../../hooks';
import { useNotifications } from '../../../../providers/NotificationsProvider';
import { NodeData } from '../../../../types';
import { DeleteDialog } from '../../../common/DeleteDialog.component';
import { Node } from '../../../common/Node.component';
import { PageContainer } from '../../../common/Page/PageContainer.component';
import { PageContent } from '../../../common/Page/PageContent.component';
import { PageHeader } from '../../../common/Page/PageHeader.component';
import { PageLoader } from '../../../common/Page/PageLoader';
import { PageTitle } from '../../../common/Page/PageTitle.component';
import { ConfigureSummarisedFinancialsDrawer } from './ConfigureSummarisedFinancialsDrawer.component';
import { EditConsolidatedGroupNameDialog } from './EditConsolidatedGroupNameDialog.component';

export const ConsolidatedGroupOverview = () => {
  const [setCurrentTab, data] =
    useOutletContext<
      [Dispatch<SetStateAction<string | false>>, App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData]
    >();
  const [openEditNameDialog, setOpenEditNameDialog] = useState(false);
  const [openConfigureSummarisedFinancials] = useModal(Modal.ConfigureSummarisedFinancials);
  const [selectedNode, setSelectedNode] = useState<NodeData>();
  const [open, setOpen] = useState(false);
  const { application } = useParams();
  const deleteNode = useDeleteNode();
  const revalidator = useRevalidator();
  const notification = useNotifications();
  const navigate = useNavigate();

  const handleCloseDialog = useCallback(() => {
    setSelectedNode(undefined);
    setOpen(false);
  }, []);

  const consolidatedGroupName = data?.consolidatedGroupName || 'Consolidated Lending Group';

  const handleSuccessfulDelete = useCallback(() => {
    setSelectedNode(undefined);
    setOpen(false);
    revalidator.revalidate();
    setCurrentTab(false);
  }, [revalidator, setCurrentTab]);

  useEffect(() => {
    setCurrentTab('consolidated-group');
  }, [setCurrentTab]);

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
    <PageContainer size={'lg'} disableGutters={false}>
      <DeleteDialog
        onDelete={() => {
          deleteNode.mutate(
            { application, node: selectedNode?.nodeId },
            {
              onSuccess: handleSuccessfulDelete,
              onError: () =>
                notification.addNotification({
                  title: 'Failed to delete node',
                  severity: 'error',
                }),
            }
          );
        }}
        onClose={handleCloseDialog}
        onCancel={handleCloseDialog}
        open={open}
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
        open={openEditNameDialog}
        title={consolidatedGroupName}
        name={consolidatedGroupName}
        onClose={() => setOpenEditNameDialog(false)}
      />

      <ConfigureSummarisedFinancialsDrawer />

      <PageHeader>
        <PageTitle
          title={consolidatedGroupName}
          iconButton={{
            icon: EditOutlined,
            props: {
              onClick: () => setOpenEditNameDialog(true),
            },
          }}
        />
      </PageHeader>

      <PageContent>
        <Stack spacing={2}>
          <Typography variant="h3">Primary Entity and Additional Entities</Typography>

          <Stack direction={'row'} spacing={2} marginBottom={2} flexWrap={'wrap'}>
            {data?.structures.map((structure, idx) => (
              <Node
                key={structure.id}
                onClickDelete={(node) => {
                  setSelectedNode(node);
                  setOpen(true);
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
        </Stack>
      </PageContent>
    </PageContainer>
  );
};
