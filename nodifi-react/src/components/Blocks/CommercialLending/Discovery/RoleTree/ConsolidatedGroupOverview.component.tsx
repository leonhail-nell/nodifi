import { DeleteDialog, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';
import { Node } from '@/components/common/Node/Node.component';
import { useDeleteNode } from '@/hooks';
import { NodeData } from '@/types';
import { NodifiEnumKindsPart } from '@/types/enums';
import { Analytics, AttachMoney, EditOutlined } from '@mui/icons-material';
import { Button, Stack, Typography } from '@mui/material';
import { useCallback, useState } from 'react';
import { Link, useParams } from 'react-router-dom';
import { EditConsolidatedGroupNameDialog } from './EditConsolidatedGroupNameDialog.component';

export const ConsolidatedGroupOverview = ({
  roleTree,
}: {
  roleTree?: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
}) => {
  const [openEditNameDialog, setOpenEditNameDialog] = useState(false);
  const [selectedNode, setSelectedNode] = useState<NodeData>();
  const [open, setOpen] = useState(false);
  const { application } = useParams();
  const deleteNode = useDeleteNode();

  const handleCloseDialog = useCallback(() => {
    setSelectedNode(undefined);
    setOpen(false);
  }, []);

  return (
    <PageContainer size={'lg'}>
      <DeleteDialog
        onDelete={() => deleteNode.mutate({ application, node: selectedNode?.nodeId })}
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
        title={'Consolidated Lending Group Name'}
        name={'Consolidated Lending Group Name'}
        onClose={() => setOpenEditNameDialog(false)}
      />

      <PageHeader>
        <PageTitle
          title="Consolidated Lending Group Name"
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
          <Typography variant="h3">Primary Borrower and SPV's</Typography>

          <Stack direction={'row'} spacing={2} marginBottom={2}>
            {roleTree?.map((structure, idx) => (
              <Link to={`/application/abc/discovery/${structure.id}`} key={structure.id}>
                <Node
                  onClickDelete={(node) => {
                    setSelectedNode(node);
                    setOpen(true);
                  }}
                  fixedWidth
                  primary={structure.kind.id === NodifiEnumKindsPart.Applicant}
                  hideDeleteAction={idx === 0 ? true : false}
                  data={{
                    nodeId: structure.id,
                    entityName: structure.entity.name,
                    kindName: structure.entity.kind.name,
                    kindId: structure.entity.kind.id,
                    partKindName:
                      structure.kind.id === NodifiEnumKindsPart.Applicant ? 'Primary Borrower' : structure.kind.name,
                    partKindId: structure.kind.id,
                    abn: 'abn' in structure.entity ? structure.entity.abn : undefined,
                    acn: 'acn' in structure.entity ? structure.entity.acn : undefined,
                    mobileNumber: 'phone' in structure.entity ? structure.entity.phone : undefined,
                    email: 'email' in structure.entity ? structure.entity.email : undefined,
                  }}
                />
              </Link>
            ))}
          </Stack>

          <Typography variant="h3">Summarised Financials</Typography>

          <Stack direction={'row'} spacing={3}>
            <Button
              color={'inherit'}
              variant="contained"
              startIcon={<AttachMoney />}
              sx={{ minWidth: 280, justifyContent: 'start' }}
            >
              Financials
            </Button>

            <Button
              color={'inherit'}
              variant={'contained'}
              startIcon={<Analytics />}
              sx={{ minWidth: 280, justifyContent: 'start' }}
            >
              Financial Analysis
            </Button>
          </Stack>
        </Stack>
      </PageContent>
    </PageContainer>
  );
};
