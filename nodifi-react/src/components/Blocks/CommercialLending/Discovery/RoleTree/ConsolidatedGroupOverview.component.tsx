import { DeleteDialog, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';
import { Node } from '@/components/common/Node/Node.component';
import { PartData } from '@/types';
import { Analytics, AttachMoney, EditOutlined } from '@mui/icons-material';
import { Button, Stack, Typography } from '@mui/material';
import { useState } from 'react';
import { Link } from 'react-router-dom';
import { EditConsolidatedGroupNameDialog } from './EditConsolidatedGroupNameDialog.component';

export const ConsolidatedGroupOverview = ({ roleTree }: { roleTree?: PartData[] }) => {
  const [openEditNameDialog, setOpenEditNameDialog] = useState(false);
  const [open, setOpen] = useState(false);

  return (
    <PageContainer size={'lg'}>
      <DeleteDialog
        onDelete={() => console.log('delete')}
        onClose={() => setOpen(false)}
        onCancel={() => setOpen(false)}
        open={open}
        title={'Delete Node?'}
      >
        <Stack spacing={2}>
          <Typography>
            Are you sure you want to delete $entityName from the structure? Any child nodes will also be unlinked from
            the tree.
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
                  onClickDelete={(nodeId: string) => {
                    console.log('delete', nodeId);
                    setOpen(true);
                  }}
                  fixedWidth
                  primary={idx === 0 ? true : false}
                  hideDeleteAction={idx === 0 ? true : false}
                  data={{
                    // TODO: Remove during integration. To show product the differences between the two components
                    primaryBorrower: idx === 0 ? true : false,
                    nodeId: structure.id,
                    kindName: structure.entity.kind.name,
                    kindId: structure.entity.kind.id,
                    partKindName: structure.kind.name,
                    partKindId: structure.kind.id,
                    abn: '123 456 789 11',
                    acn: '123 456 789 11',
                    mobileNumber: '0400 000 000',
                    email: 'email@name.com',
                  }}
                />
              </Link>
            ))}
          </Stack>

          <Typography variant="h3">Summarised Financials</Typography>

          <Stack direction={'row'} spacing={2}>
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
