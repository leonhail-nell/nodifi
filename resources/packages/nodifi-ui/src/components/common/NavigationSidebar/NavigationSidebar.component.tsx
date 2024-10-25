import { BugFeedbackButton, NavigationItem } from '@/components';
import {
  ApplicationCategory,
  ApplicationNavigationItems,
  ConsolidatedGroupNavigationItems,
  ExitApplicationTo,
  NodeNavigationItems,
} from '@/constants';
import { useNavigationContext } from '@/providers';
import { NodifiEnumValuesApplicationType, TypeOfNodifiEnumValuesApplicationType } from '@/types/enums';
import { ensurePersonOrBusinessKindId } from '@/utils';
import { Button, List, Stack, Typography } from '@mui/material';
import { useCallback } from 'react';
import { Link, NavLink, resolvePath, useLocation, useNavigate } from 'react-router-dom';
import { Node } from '../Node/Node.component';

const ConsolidatedGroupList = () => {
  const { application } = useNavigationContext();

  const createPath = useCallback((route: string) => {
    return `commercial-lending/discovery/role-tree/consolidated-group/${route}`;
  }, []);

  if (!application) return null;

  return (
    <List>
      {ConsolidatedGroupNavigationItems.map((item, index) => (
        <NavLink key={index} to={createPath(item.route)} relative="path">
          {({ isActive }) => <NavigationItem title={item.title} icon={item.icon} isActive={isActive} />}
        </NavLink>
      ))}
    </List>
  );
};

const ApplicationList = () => {
  const { application } = useNavigationContext();

  if (!application || !application.applicationType) return null;

  return (
    <List>
      {ApplicationNavigationItems(application.applicationType).map((item, index) => (
        <NavLink key={index} to={item.route} relative="path">
          {({ isActive }) => <NavigationItem title={item.title} icon={item.icon} isActive={isActive} />}
        </NavLink>
      ))}
      {application.applicationType === NodifiEnumValuesApplicationType.CommercialLending && (
        <Stack spacing={1}>
          <Typography variant={'body2'}>Pilot</Typography>
          <BugFeedbackButton
            featureRequestUrl={'https://mycrm.canny.io/commercial-credit-papers'}
            bugReportUrl={'https://forms.clickup.com/36826178/f/133v22-198496/2DSKWXORBFP636S0AY'}
          />
        </Stack>
      )}
    </List>
  );
};

type NodeListProps = {
  applicationType?: TypeOfNodifiEnumValuesApplicationType | null;
  nodeId: string;
  entityParentKindId: string;
  structureId?: string;
};

const NodeList = ({ applicationType, nodeId, entityParentKindId, structureId }: NodeListProps) => {
  const createPath = useCallback(
    (route: string) => {
      switch (applicationType) {
        case NodifiEnumValuesApplicationType.CommercialCompany:
        case NodifiEnumValuesApplicationType.CommercialTrustCompanyTrustee:
        case NodifiEnumValuesApplicationType.CommercialPAYGChattelMortgage:
        case NodifiEnumValuesApplicationType.CommercialPartnership:
          return `commercial-asset/entity-structure/role-tree/${structureId}/${nodeId}/${route}`;
        case NodifiEnumValuesApplicationType.CommercialLending:
          return `commercial-lending/discovery/role-tree/${structureId}/${nodeId}/${route}`;
        default:
          throw new Error('Invalid application type - Cannot create paths');
      }
    },
    [applicationType, nodeId, structureId]
  );

  if (!applicationType) {
    throw new Error('Application type is required');
  }

  return (
    <List>
      {NodeNavigationItems(applicationType, ensurePersonOrBusinessKindId(entityParentKindId)).map((item, index) => (
        <NavLink key={index} to={createPath(item.route)}>
          {({ isActive }) => <NavigationItem title={item.title} icon={item.icon} isActive={isActive} />}
        </NavLink>
      ))}
    </List>
  );
};

export const NavigationSidebar = () => {
  const { application, structure, node } = useNavigationContext();
  const navigate = useNavigate();
  const { pathname } = useLocation();

  const nodeNavigation =
    (!pathname.includes('create') && node) ||
    (pathname.includes('assets-and-liabilities') && pathname.includes('create') && node) ||
    (pathname.includes('income') && pathname.includes('create') && node);

  const isConsolidatedGroup = ['consolidated-group/financial-analysis', 'consolidated-group/financial-data'].some(
    (route) => pathname.includes(route)
  );

  return (
    <Stack
      direction="column"
      spacing={2}
      sx={(theme) => ({
        paddingX: theme.spacing(2),
        paddingY: theme.spacing(3),
        width: theme.spacing(32),
        flexShrink: 0,
        backgroundColor: theme.palette.grey[100],
      })}
    >
      <Stack>
        <Typography variant="h6" color={(theme) => theme.palette.text.secondary}>
          {ApplicationCategory(application?.applicationType)}
        </Typography>

        <Typography variant="h3">Application</Typography>
      </Stack>

      <Typography variant="body2">{application?.name}</Typography>

      {nodeNavigation && (
        <Node
          primary
          onClickBack={() =>
            pathname.includes('financial-analysis')
              ? navigate(resolvePath('../../..', pathname).pathname)
              : navigate(resolvePath('../..', pathname).pathname)
          }
          showBackButton
          hideDeleteAction
          data={{
            nodeId: node.id,
            kindName: node.entity.kind?.name,
            kindId: node.entity.kind?.id,
            partKindName: node.kind?.name,
            partKindId: node.kind?.id,
            entityName: node.entity.name,
            abn: 'abn' in node.entity ? node.entity.abn : '',
            acn: 'acn' in node.entity ? node.entity.acn : '',
            mobileNumber: 'phone' in node.entity ? node.entity.phone : '',
            email: 'email' in node.entity ? node.entity.email : '',
          }}
        />
      )}

      {isConsolidatedGroup && (
        <Node
          primary
          onClickBack={() =>
            pathname.includes('financial-analysis')
              ? navigate(resolvePath('../..', pathname).pathname)
              : navigate(resolvePath('..', pathname).pathname)
          }
          showBackButton
          hideDeleteAction
          data={{
            nodeId: '',
            kindName: '',
            kindId: '',
            partKindName: '',
            partKindId: '',
            entityName: structure?.meta.consolidatedGroupName || 'Consolidated Group',
            abn: '',
            acn: '',
            mobileNumber: '',
            email: '',
          }}
        />
      )}

      {isConsolidatedGroup ? (
        <Stack sx={{ flexGrow: 1, overflow: 'auto' }}>
          <ConsolidatedGroupList />
        </Stack>
      ) : (
        <Stack sx={{ flexGrow: 1, overflow: 'auto' }}>
          {nodeNavigation ? (
            <NodeList
              applicationType={application?.applicationType}
              nodeId={node.id}
              structureId={structure?.id}
              entityParentKindId={node.entity.parentKind.id}
            />
          ) : (
            <ApplicationList />
          )}
        </Stack>
      )}

      <Link to={ExitApplicationTo(application.guid, application?.applicationType)}>
        <Stack>
          <Button
            variant="contained"
            disableRipple
            disableElevation
            sx={(theme) => ({
              color: theme.palette.text.primary,
              backgroundColor: theme.palette.grey[200],
              '&:hover': {
                backgroundColor: theme.palette.grey[300],
              },
            })}
          >
            <Typography variant="body2">Save & Exit</Typography>
          </Button>
        </Stack>
      </Link>
    </Stack>
  );
};
