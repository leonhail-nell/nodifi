import { NavBarNode, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';
import { PartData } from '@/types';
import { Analytics, AttachMoney, EditOutlined } from '@mui/icons-material';
import { Button, Stack, Typography } from '@mui/material';
import { useState } from 'react';
import { Link } from 'react-router-dom';
import { EditConsolidatedGroupNameDialog } from './EditConsolidatedGroupNameDialog.component';

export const ConsolidatedGroupOverview = ({ roleTree }: { roleTree?: PartData[] }) => {
  const [openEditNameDialog, setOpenEditNameDialog] = useState(false);

  return (
    <PageContainer size={'lg'}>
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
                <NavBarNode
                  width={280}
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
                  title={'Entity Name'}
                  abn={'12 345 678 763'}
                  acn={'12 345 678 934'}
                  kind={{ id: '5-2', name: 'Company' }}
                  partKind={{
                    id: '4-2',
                    name: 'Trustee',
                  }}
                  hideBackButton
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
