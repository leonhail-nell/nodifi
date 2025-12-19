import { Button, List, Stack, Typography } from '@mui/material';
import {
  NodifiEnumKindsBusiness,
  TypeOfNodifiEnumApplicantType,
  TypeOfNodifiEnumValuesApplicationType,
} from '@nodifi/types';
import { ensurePersonOrBusinessKindId } from '@nodifi/utils';
import { useCallback, useMemo } from 'react';
import { Link, NavLink, useLocation, useNavigate } from 'react-router';
import {
  BusinessEntityNavigationItems,
  BusinessNavigationItems,
  CommercialLendingNavigationItems,
  CommercialLendingNodeBusinessNavigationItems,
  CommercialLendingNodePeopleNavigationItems,
  ConsolidatedGroupNavigationItems,
  IndividualNavigationItems,
} from '../../../constants';
import { useApplicationType } from '../../../hooks';
import { useApplicationNavigationContext } from '../../../providers';
import { BugReportButton } from '../BugReportButton.component';
import { Node } from '../Node.component';
import { NavigationItem } from './NavigationItem.component';

type NodeListProps = {
  applicantType?: TypeOfNodifiEnumApplicantType | null;
  applicationType?: TypeOfNodifiEnumValuesApplicationType | null;
  nodeId: string;
  entityParentKindId: string;
  structureId?: string;
  isRootNode?: boolean;
  isSoleTrader?: boolean;
};

const ConsolidatedGroupList = () => {
  const { application } = useApplicationNavigationContext();

  const createPath = useCallback((route: string) => {
    return `commercial/discovery/role-tree/consolidated-group/${route}`;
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
  const { application } = useApplicationNavigationContext();
  const { isCommercial, isIndividualForBusiness, isIndividualNotForBusiness, isBusiness } = useApplicationType();

  const applicationNavigationItems = useMemo(() => {
    if (isCommercial) {
      return CommercialLendingNavigationItems;
    }

    if (isIndividualNotForBusiness) {
      return IndividualNavigationItems.filter((item) => !['individual/guarantor'].includes(item.route));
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
        <BugReportButton />
      </Stack>
    </List>
  );
};

const NodeList = ({
  nodeId,
  entityParentKindId,
  structureId,
  isRootNode = false,
  isSoleTrader = false,
}: NodeListProps) => {
  const { application } = useApplicationNavigationContext();
  const { isCommercial, isBusiness, isIndividualForBusiness } = useApplicationType();

  const createPath = useCallback(
    (route: string) => {
      if (isIndividualForBusiness) {
        return `individual/guarantor/role-tree/${structureId}/${nodeId}/${route}`;
      }

      if (isCommercial) {
        return `commercial/discovery/role-tree/${structureId}/${nodeId}/${route}`;
      }

      return `business/entity-structure/role-tree/${structureId}/${nodeId}/${route}`;
    },
    [nodeId, structureId, isCommercial, isIndividualForBusiness]
  );

  const nodeNavigationItems = useMemo(() => {
    if (isCommercial) {
      return ensurePersonOrBusinessKindId(entityParentKindId) === NodifiEnumKindsBusiness.Business
        ? CommercialLendingNodeBusinessNavigationItems
        : CommercialLendingNodePeopleNavigationItems.filter((item) => {
            if (!isRootNode && (item.route === 'financial-data' || item.route === 'financial-analysis')) {
              return false;
            }

            if (!isSoleTrader && item.route === 'business-details') {
              return false;
            }

            return true;
          });
    }

    if (isBusiness || isIndividualForBusiness) {
      return ensurePersonOrBusinessKindId(entityParentKindId) === NodifiEnumKindsBusiness.Business
        ? BusinessEntityNavigationItems.filter((item) => !['expenses'].includes(item.route))
        : BusinessEntityNavigationItems;
    }

    return [];
  }, [isCommercial, isBusiness, isIndividualForBusiness, entityParentKindId, isRootNode, isSoleTrader]);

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
  const { application, structure, node } = useApplicationNavigationContext();
  const { pathname } = useLocation();
  const { isCommercial, isBusiness, isIndividualForBusiness } = useApplicationType();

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
    if (isCommercial) {
      return `/v2/applications/${application?.guid}`;
    }

    return `/v2/applications/${application?.guid}/loan-details`;
  }, [isCommercial, application?.guid]);

  const backPathName = useMemo(() => {
    if (isIndividualForBusiness) {
      return `/v2/applications/${application?.guid}/individual/guarantor`;
    }

    if (isConsolidatedGroup) {
      return `/v2/applications/${application?.guid}/commercial/discovery/role-tree/consolidated-group`;
    }

    return `/v2/applications/${application?.guid}/${isCommercial ? 'commercial/discovery' : 'business/entity-structure'}`;
  }, [application?.guid, isCommercial, isConsolidatedGroup, isIndividualForBusiness]);

  const handleNodeClickBack = useCallback(() => navigate(backPathName), [navigate, backPathName]);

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
          onClickBack={handleNodeClickBack}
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
          onClickBack={handleNodeClickBack}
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
              isRootNode={node.meta?.isRootNode}
              isSoleTrader={'isSoleTrader' in node.entity ? node.entity.isSoleTrader : false}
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
