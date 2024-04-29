import { PageActions } from '@/components';
import { NodifiEnumKindsPart } from '@/types/enums';
import { Add } from '@mui/icons-material';
import { Button, Container, Stack, Tab, Tabs } from '@mui/material';
import { truncate } from 'lodash';
import { useState } from 'react';
import { Link, Outlet, useLoaderData, useMatch, useNavigate } from 'react-router-dom';

export const RoleTreeLayout = () => {
  const data = useLoaderData() as App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData | undefined;
  const [currentTab, setCurrentTab] = useState<string | false>(false);
  const navigate = useNavigate();

  const isNodeDetailsRoute = useMatch('/v2/applications/:application/discovery/role-tree/:structure/:node/details');

  const isCreateBusinessRoute = useMatch(
    '/v2/applications/:application/discovery/role-tree/:structure/:node/business/create'
  );

  const isCreatePersonRoute = useMatch(
    '/v2/applications/:application/discovery/role-tree/:structure/:node/person/create'
  );

  const isFinancialAnalysisRoute = useMatch(
    '/v2/applications/:application/discovery/role-tree/:node/financial-analysis/*'
  );

  const isFinancialDataRoute = useMatch('/v2/applications/:application/discovery/role-tree/:node/financial-data');

  const tabLabel = (node: App.ApplicationForms.RoleTree.Data.Responses.NodeData, index?: number) => {
    if (node.kind.id === NodifiEnumKindsPart.Applicant) {
      return 'Primary Entity';
    }

    const entityName = node.entity.name ? node.entity.name : `Unrelated Entity ${index}`;

    return node.meta.purpose ? `${truncate(node.meta.purpose)} - ${entityName}` : entityName;
  };

  const isRoute =
    isNodeDetailsRoute ||
    isCreateBusinessRoute ||
    isCreatePersonRoute ||
    isFinancialAnalysisRoute ||
    isFinancialDataRoute;

  return (
    <Stack height={'100%'}>
      {!isRoute && (
        <Stack direction={'row'} justifyContent={'space-between'} sx={{ borderBottom: 1, borderColor: 'divider' }}>
          <Tabs value={currentTab}>
            {data?.hasConsolidatedGroup && (
              <Tab
                label="Consolidated Group"
                disabled={!data?.hasConsolidatedGroup}
                component={Link}
                to={'./consolidated-group'}
                value={'consolidated-group'}
              />
            )}
            {data?.structures?.map((structure, index) => (
              <Tab
                id={`${structure.entity.name}-${index}`}
                key={index}
                component={Link}
                to={`./${structure.id}`}
                label={tabLabel(structure, index)}
                value={structure.id}
              />
            ))}
          </Tabs>

          <Link
            to={`../spv/create`}
            relative="path"
            state={
              {
                partKind: { name: 'Special Purpose Vehicle', id: NodifiEnumKindsPart.SpecialPurposeVehicle },
              } satisfies { partKind: App.Data.KindData }
            }
          >
            <Button variant={'text'} startIcon={<Add />}>
              Entity
            </Button>
          </Link>
        </Stack>
      )}

      <Outlet context={[setCurrentTab, data]} />

      {!isRoute && (
        <Container maxWidth={'lg'}>
          <PageActions
            primaryAction={{
              text: 'Next',
              onClick: () => navigate('../../feasibility', { relative: 'path' }),
            }}
            tertiaryAction={{
              text: 'Back',
              onClick: () => navigate('../../enquiry', { relative: 'path' }),
            }}
          />
        </Container>
      )}
    </Stack>
  );
};
