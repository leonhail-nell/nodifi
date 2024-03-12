import { ConsolidatedGroupOverview, PageLoader, RoleTree as RoleTreeBlock } from '@/components';
import { useRoleTree } from '@/hooks/CommercialLending/Discovery/useRoleTree';
import { NodifiEnumKindsPart } from '@/types/enums';
import { Add } from '@mui/icons-material';
import { TabContext, TabList, TabPanel } from '@mui/lab';
import { Box, Button, Stack, Tab, Typography } from '@mui/material';
import { useState } from 'react';
import { Link, useLocation, useParams } from 'react-router-dom';
import { ReactFlowProvider } from 'reactflow';
import 'reactflow/dist/style.css';

const ConsolidatedGroupTab = 'consolidated-group' as const;

const RoleTreeTabs = ({
  handleChange,
  roleTree,
}: {
  handleChange: (value: string) => void;
  roleTree?: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
}) => {
  const { application } = useParams();

  return (
    <Stack direction={'row'} justifyContent={'space-between'} alignItems={'centre'}>
      <TabList onChange={(_e, value) => handleChange(value)}>
        {(roleTree?.length || 0) > 0 && <Tab label="Consolidated Group" value={ConsolidatedGroupTab} />}
        {roleTree?.map((structure, index) => (
          <Tab
            id={`${structure.entity.name}-${index}`}
            key={index}
            label={structure.entity.name}
            component={Link}
            value={structure.id}
            to={`/application/${application}/discovery/${structure.id}`}
          />
        ))}
      </TabList>

      <Link
        to={`../spv/create`}
        relative="path"
        // TODO: Add correct ID for SPV
        state={{ type: 'Special Purpose Vehicle', id: 'to-be-added' }}
      >
        <Button variant={'text'} startIcon={<Add />}>
          SPV
        </Button>
      </Link>
    </Stack>
  );
};

export const RoleTree = () => {
  const location = useLocation();
  const { application, structure } = useParams();
  const isConsolidatedGroup = location.pathname.includes(ConsolidatedGroupTab);

  const roleTree = useRoleTree(application);

  const [currentTab, setCurrentTab] = useState(
    isConsolidatedGroup ? ConsolidatedGroupTab : structure || roleTree?.data?.structures[0]?.id || ''
  );

  const handleChange = (newValue: string) => {
    setCurrentTab(newValue);
  };

  const hasPrimaryBorrower = Boolean(
    roleTree?.data?.structures.find((structure) => structure.kind.id === NodifiEnumKindsPart.Applicant)
  );

  if (roleTree.isLoading) {
    return <PageLoader isLoading={true} />;
  }

  return (
    <TabContext value={currentTab}>
      <Stack height={'100%'}>
        {hasPrimaryBorrower ? (
          <RoleTreeTabs handleChange={handleChange} roleTree={roleTree.data?.structures} />
        ) : (
          <NoPrimaryBorrower />
        )}

        <TabPanel value={ConsolidatedGroupTab} sx={{ padding: 0, flexGrow: 1 }}>
          <ConsolidatedGroupOverview roleTree={roleTree.data?.structures} />
        </TabPanel>

        {roleTree.data?.structures?.map((structure) => (
          <TabPanel key={structure.id} value={structure.id} sx={{ flexGrow: 1 }}>
            <ReactFlowProvider>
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
                {roleTree.isFetching ? <PageLoader isLoading /> : <RoleTreeBlock data={structure} />}
              </Box>
            </ReactFlowProvider>
          </TabPanel>
        ))}
      </Stack>
    </TabContext>
  );
};

const NoPrimaryBorrower = () => {
  return (
    <Stack width={'100%'} height={'100%'} direction={'row'} justifyContent={'center'} alignContent={'center'}>
      <Stack alignContent={'center'} justifyContent={'center'} width={350} spacing={2}>
        <Typography variant="h2">No Primary Borrower Set</Typography>

        <Stack alignItems={'center'}>
          <Typography variant="body1" maxWidth={280} textAlign={'center'}>
            Please add a primary borrower prior to completing the Discovery.
          </Typography>
        </Stack>

        <Stack alignItems={'center'}>
          {/* TODO: Link to create primary borrower step */}
          <Link to="/">
            <Button variant="contained" startIcon={<Add />} sx={{ maxWidth: 180 }}>
              Primary Borrower
            </Button>
          </Link>
        </Stack>
      </Stack>
    </Stack>
  );
};
