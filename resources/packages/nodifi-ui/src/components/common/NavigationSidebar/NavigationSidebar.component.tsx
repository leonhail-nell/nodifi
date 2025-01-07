import { BugFeedbackButton, BugFeedbackDialog, NavigationItem, Node } from '@/components';
import {
  BusinessEntityNavigationItems,
  BusinessNavigationItems,
  CommercialLendingNavigationItems,
  CommercialLendingNodeBusinessNavigationItems,
  CommercialLendingNodePeopleNavigationItems,
  ConsolidatedGroupNavigationItems,
  IndividualNavigationItems,
  Modal,
} from '@/constants';
import { useApplicationType, useFeatureAccess, useModal } from '@/hooks';
import { useNavigationContext } from '@/providers';
import {
  NodifiEnumKindsBusiness,
  TypeOfNodifiEnumApplicantType,
  TypeOfNodifiEnumValuesApplicationType,
} from '@/types/enums';
import { ensurePersonOrBusinessKindId } from '@/utils';
import { Button, List, Stack, Typography } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { Link, NavLink, resolvePath, useLocation, useNavigate } from 'react-router-dom';

const ConsolidatedGroupList = () => {
  const { application } = useNavigationContext();

  const createPath = useCallback((route: string) => {
    return `commercial-lending/discovery/role-tree/consolidated-group/${route}`;
  }, []);

  if (!application) {
    return null;
  }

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
  const { isCommercial, isIndividualForBusiness, isIndividualNotForBusiness, isBusiness } = useApplicationType();
  const [open] = useModal(Modal.BugFeedbackDialog);

  const applicationNavigationItems = useMemo(() => {
    if (isCommercial) {
      return CommercialLendingNavigationItems;
    }

    if (isIndividualNotForBusiness) {
      return IndividualNavigationItems;
    }

    if (isIndividualForBusiness) {
      return IndividualNavigationItems.filter(
        (item) => !['individual/preferences-and-priorities'].includes(item.route)
      );
    }

    if (isBusiness) {
      return BusinessNavigationItems;
    }

    throw new Error('Unsupported application type');
  }, [isCommercial, isIndividualNotForBusiness, isIndividualForBusiness, isBusiness]);

  if (!application) {
    return null;
  }

  return (
    <List>
      {applicationNavigationItems.map((item, index) => (
        <NavLink key={index} to={item.route} relative="path">
          {({ isActive }) => <NavigationItem title={item.title} icon={item.icon} isActive={isActive} />}
        </NavLink>
      ))}
      <Stack spacing={1}>
        <Typography variant={'body2'}>Pilot</Typography>
        <BugFeedbackButton onClick={open} />

        <BugFeedbackDialog />
      </Stack>
    </List>
  );
};

type NodeListProps = {
  applicantType?: TypeOfNodifiEnumApplicantType | null;
  applicationType?: TypeOfNodifiEnumValuesApplicationType | null;
  nodeId: string;
  entityParentKindId: string;
  structureId?: string;
};

const NodeList = ({ nodeId, entityParentKindId, structureId }: NodeListProps) => {
  const { application } = useNavigationContext();
  const { isCommercial, isBusiness } = useApplicationType();

  const createPath = useCallback(
    (route: string) => {
      if (isCommercial) {
        return `commercial-lending/discovery/role-tree/${structureId}/${nodeId}/${route}`;
      }

      return `business/entity-structure/role-tree/${structureId}/${nodeId}/${route}`;
    },
    [nodeId, structureId, isCommercial]
  );

  const nodeNavigationItems = useMemo(() => {
    if (isCommercial) {
      return ensurePersonOrBusinessKindId(entityParentKindId) === NodifiEnumKindsBusiness.Business
        ? CommercialLendingNodeBusinessNavigationItems
        : CommercialLendingNodePeopleNavigationItems;
    }

    if (isBusiness) {
      return ensurePersonOrBusinessKindId(entityParentKindId) === NodifiEnumKindsBusiness.Business
        ? BusinessEntityNavigationItems.filter((item) => !['expenses'].includes(item.route))
        : BusinessEntityNavigationItems;
    }

    return [];
  }, [isCommercial, isBusiness, entityParentKindId]);

  if (!application?.applicationType) {
    throw new Error('Application type is required');
  }

  return (
    <List>
      {nodeNavigationItems.map((item, index) => (
        <NavLink key={index} to={createPath(item.route)}>
          {({ isActive }) => <NavigationItem title={item.title} icon={item.icon} isActive={isActive} />}
        </NavLink>
      ))}
    </List>
  );
};

export const NavigationSidebar = () => {
  const navigate = useNavigate();
  const { application, structure, node } = useNavigationContext();
  const { pathname } = useLocation();
  const { isCommercial, isBusiness } = useApplicationType();
  const { isAccessible } = useFeatureAccess();

  const nodeNavigation = useMemo(
    () =>
      (!pathname.includes('create') && node) ||
      (pathname.includes('assets-and-liabilities') && pathname.includes('create') && node) ||
      (pathname.includes('income') && pathname.includes('create') && node),
    [pathname, node]
  );

  const isConsolidatedGroup = useMemo(
    () =>
      ['consolidated-group/financial-analysis', 'consolidated-group/financial-data'].some((route) =>
        pathname.includes(route)
      ),
    [pathname]
  );

  const applicationCategory = useMemo(() => {
    if (isCommercial) {
      return 'Commercial';
    }

    return isBusiness ? 'Business' : 'Individual';
  }, [isCommercial, isBusiness]);

  const exitApplicationTo = useMemo(() => {
    if (isCommercial && isAccessible('commercialEnablement')) {
      return `/v2/applications/${application?.guid}/entities`;
    }

    if (isCommercial) {
      return '/credit-paper';
    }

    return `/v2/applications/${application?.guid}/loan-details`;
  }, [isCommercial, application?.guid, isAccessible]);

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
        <Typography variant="h6" sx={{ color: (theme) => theme.palette.text.secondary }}>
          {applicationCategory}
        </Typography>

        <Typography variant="h3">Application</Typography>
      </Stack>

      <Typography variant="body2">{application?.name}</Typography>

      {node && nodeNavigation && (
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
          {node && nodeNavigation ? (
            <NodeList
              applicationType={application?.applicationType}
              applicantType={application?.applicantType}
              nodeId={node.id}
              structureId={structure?.id}
              entityParentKindId={node.entity.parentKind.id}
            />
          ) : (
            <ApplicationList />
          )}
        </Stack>
      )}

      <Link to={exitApplicationTo}>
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
