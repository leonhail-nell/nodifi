import CampaignOutlined from '@mui/icons-material/CampaignOutlined';
import ContactsOutlined from '@mui/icons-material/ContactsOutlined';
import EventNoteOutlined from '@mui/icons-material/EventNoteOutlined';
import FactCheckOutlined from '@mui/icons-material/FactCheckOutlined';
import PersonAddAltOutlined from '@mui/icons-material/PersonAddAltOutlined';
import SmsOutlined from '@mui/icons-material/SmsOutlined';
import TaskOutlined from '@mui/icons-material/TaskOutlined';
import { Box, Button, Stack, useMediaQuery } from '@mui/material';
import { t } from '@nodifi/i18n';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { applications } from '@nodifi/paths/shared/applications.paths';
import { groups } from '@nodifi/paths/shared/groups.paths';
import { individuals } from '@nodifi/paths/shared/individuals.paths';
import { organisations } from '@nodifi/paths/shared/organisations.paths';
import { CrmEnumsScratchpadEntityType, TypeOfEnumsApplicationsApplicationFormType } from '@nodifi/types';
import { useCallback, useLayoutEffect, useMemo, useRef, useState } from 'react';
import { useBlocker, useNavigate, useParams } from 'react-router-dom';
import { EasingValue } from '../../../constants';
import { useApplication, useCurrentUser, useRouteHandle } from '../../../hooks';
import { useLayoutProvider, usePlatformContext } from '../../../providers';
import { Motion } from '../Motion';
import { ActionsContent } from './ActionsContent.component';
import { ApplicationBarTab } from './ApplicationBarTab.component';
import { ApplicationStageAndStatus } from './ApplicationStageAndStatus.component';
import { AssignedToEntity } from './AssignedToEntity.component';
import { ContactsContent } from './ContactsContent.component';
import { IntroducerContent } from './IntroducerContent.component';
import { MarketingContent } from './MarketingContent.component';
import { ScratchContent } from './ScratchContent.component';
import { SMSContent } from './SMSContent.component';
import { ToDoContent } from './ToDoContent.component';

const applicationBarTabs = {
  contacts: {
    id: 'contacts',
    name: 'Contacts',
    icon: ContactsOutlined,
  },
  actions: {
    id: 'actions',
    name: 'Actions',
    icon: TaskOutlined,
  },
  introducer: {
    id: 'introducer',
    name: 'Introducer',
    icon: PersonAddAltOutlined,
  },
  marketing: {
    id: 'marketing',
    name: 'Marketing',
    icon: CampaignOutlined,
  },
  todo: {
    id: 'todo',
    name: 'To Do',
    icon: FactCheckOutlined,
  },
  scratch: {
    id: 'scratch',
    name: 'Scratch',
    icon: EventNoteOutlined,
  },
  sms: {
    id: 'sms',
    name: 'SMS',
    icon: SmsOutlined,
  },
} as const;

const TAB_STRIP_WIDTH = 64;
const CONTENT_PANEL_WIDTH = 288;
const APPLICATIONBAR_WIDTH = TAB_STRIP_WIDTH + CONTENT_PANEL_WIDTH;

export const ApplicationBar = () => {
  const { application, individual, organisation, group } = useParams();
  const { isAfx } = usePlatformContext();
  const {
    applicationBarControl: { isApplicationBarOpen, handleOpenApplicationBar },
  } = useLayoutProvider();
  const { context } = useRouteHandle();
  const { isNewCrm, isStandalone } = useCurrentUser();
  const { data: applicationData } = useApplication(application);
  const [currentTab, setCurrentTab] = useState<string>('');
  const currentTabRef = useRef(currentTab);
  currentTabRef.current = currentTab;
  const isXlOrLarger = useMediaQuery((theme) => theme.breakpoints.up('xl'));
  const isMediumOrLarger = useMediaQuery((theme) => theme.breakpoints.up('md'));
  const navigate = useNavigate();

  const isTablet = useMemo(() => isMediumOrLarger && !isXlOrLarger, [isMediumOrLarger, isXlOrLarger]);

  const applicationBarTabsByContext = useMemo(
    () => ({
      [paths.applications.path]: [
        ...(applicationData?.applicationFormType === 'individual' ? [applicationBarTabs.contacts] : []),
        applicationBarTabs.actions,
        ...(isNewCrm
          ? [...(applicationData?.introducerDetails ? [applicationBarTabs.introducer] : []), applicationBarTabs.todo]
          : []),

        ...(isNewCrm || isStandalone ? [applicationBarTabs.scratch, applicationBarTabs.sms] : []),
      ],
      [paths.individuals.path]: [
        applicationBarTabs.actions,
        applicationBarTabs.marketing,
        applicationBarTabs.scratch,
        applicationBarTabs.sms,
      ],
      [paths.organisations.path]: [applicationBarTabs.actions, applicationBarTabs.scratch],
      [paths.groups.path]: [applicationBarTabs.scratch],
    }),
    [applicationData?.applicationFormType, applicationData?.introducerDetails, isNewCrm, isStandalone]
  );

  const entityType = useMemo(() => {
    switch (context) {
      case paths.individuals.path:
        return CrmEnumsScratchpadEntityType.Individuals;
      case paths.organisations.path:
        return CrmEnumsScratchpadEntityType.Organisations;
      case paths.groups.path:
        return CrmEnumsScratchpadEntityType.Collections;
      default:
        return CrmEnumsScratchpadEntityType.Applications;
    }
  }, [context]);

  const applicationBarContent = useMemo(() => {
    switch (currentTab) {
      case applicationBarTabs.contacts.id:
        return <ContactsContent />;
      case applicationBarTabs.actions.id:
        return <ActionsContent />;
      case applicationBarTabs.introducer.id:
        return <IntroducerContent introducerData={applicationData?.introducerDetails} />;
      case applicationBarTabs.marketing.id:
        return <MarketingContent />;
      case applicationBarTabs.todo.id:
        return <ToDoContent />;
      case applicationBarTabs.scratch.id:
        return (
          <ScratchContent entityId={application || organisation || group || individual || ''} entityType={entityType} />
        );
      case applicationBarTabs.sms.id:
        return <SMSContent />;
      default:
        return null;
    }
  }, [application, applicationData?.introducerDetails, currentTab, entityType, group, individual, organisation]);

  const applicationContext: TypeOfEnumsApplicationsApplicationFormType = useMemo(
    () => applicationData?.applicationFormType || 'individual',
    [applicationData]
  );

  const handleDisableEditContext = useMemo(() => {
    switch (context) {
      case groups.groups.path:
      case organisations.organisations.path:
      case individuals.individuals.path:
        return false;
      case applications.applications.path:
      default:
        return applicationData?.applicationUserContext?.isEditApplicationDisabled;
    }
  }, [applicationData, context]);

  const handleEditContext = useCallback(() => {
    switch (context) {
      case groups.groups.path:
        return navigate(paths.groups.group.edit.href(group || ''));
      case organisations.organisations.path:
        return navigate(paths.organisations.organisation.edit.href(organisation || ''));
      case individuals.individuals.path:
        return navigate(paths.individuals.individual.edit.href(individual || ''));
      case applications.applications.path:
      default:
        return navigate(paths.applications.application[applicationContext].href(application || ''));
    }
  }, [applicationContext, context, navigate, application, individual, organisation, group]);

  const handleTabClick = useCallback(
    (tabId: string) => {
      if (!isXlOrLarger && !isApplicationBarOpen) {
        handleOpenApplicationBar(true);
        setCurrentTab(tabId);
        return;
      }

      if (!isXlOrLarger && currentTabRef.current === tabId) {
        handleOpenApplicationBar(false);
        return;
      }

      setCurrentTab(tabId);
    },
    [isXlOrLarger, isApplicationBarOpen, handleOpenApplicationBar]
  );

  useBlocker(({ currentLocation, nextLocation }) => {
    // Close the content panel on route changes for tablet and mobile
    if (!isXlOrLarger && currentLocation.pathname !== nextLocation.pathname) {
      handleOpenApplicationBar(false);
    }

    return false;
  });

  useLayoutEffect(() => {
    if (isXlOrLarger) {
      handleOpenApplicationBar(true);
    }

    if (context) {
      setCurrentTab(applicationBarTabsByContext[context]?.[0]?.id || '');
    }
  }, [isXlOrLarger, applicationBarTabsByContext, context, setCurrentTab, handleOpenApplicationBar]);

  // Shared dark overlay backdrop for tablet and mobile
  const backdrop = useMemo(
    () => (
      <Motion
        type={'fade'}
        value={1}
        animate={isApplicationBarOpen}
        initial={{ opacity: 0 }}
        style={{ position: 'fixed', zIndex: 4 }}
      >
        <Stack
          component={'div'}
          sx={{
            position: 'fixed',
            width: '100%',
            height: '100%',
            backgroundColor: 'rgba(0,0,0,0.5)',
            pointerEvents: isApplicationBarOpen ? 'auto' : 'none',
            zIndex: 1,
          }}
          onClick={() => handleOpenApplicationBar(false)}
        />
      </Motion>
    ),
    [isApplicationBarOpen, handleOpenApplicationBar]
  );

  // Shared content panel (white section with entity info, edit button, and tab content)
  const contentPanel = useMemo(
    () => (
      <Stack flexGrow={1} height={'100%'}>
        <Stack p={2} alignContent={'center'} justifyContent={'center'} gap={1}>
          {!isAfx && (
            <AssignedToEntity
              entityType={entityType}
              entityId={application || organisation || group || individual || ''}
            />
          )}

          {context === applications.applications.path && <ApplicationStageAndStatus />}

          <Box>
            <Button
              variant={'light'}
              onClick={handleEditContext}
              sx={{ color: (theme) => theme.palette.primary.main, width: '100%' }}
              disabled={handleDisableEditContext}
            >
              Edit {context && t(`${context}.singular`, { ns: 'context' })}
            </Button>
          </Box>
        </Stack>

        <Stack flex={1} overflow={'auto'} px={2} pb={10} minHeight={0}>
          {applicationBarContent}
        </Stack>
      </Stack>
    ),
    [
      isAfx,
      entityType,
      application,
      organisation,
      group,
      individual,
      context,
      handleEditContext,
      handleDisableEditContext,
      applicationBarContent,
    ]
  );

  // Shared grey tab strip (icons column)
  const tabStrip = useMemo(
    () => (
      <Stack
        justifyContent={'flex-start'}
        alignItems={'center'}
        height={'100%'}
        maxWidth={TAB_STRIP_WIDTH}
        minWidth={TAB_STRIP_WIDTH}
        p={1}
        sx={(theme) => ({
          background: theme.palette.grey[50],
          borderLeft: `1px solid ${theme.palette.grey[300]}`,
        })}
      >
        {(context ? (applicationBarTabsByContext[context] ?? []) : []).map((tab) => (
          <ApplicationBarTab
            key={tab.id}
            id={tab.id}
            name={tab.name}
            icon={tab.icon}
            currentTab={currentTab}
            onClick={() => handleTabClick(tab.id)}
          />
        ))}
      </Stack>
    ),
    [applicationBarTabsByContext, context, currentTab, handleTabClick]
  );

  if (!context || !applicationBarTabsByContext[context]) {
    return null;
  }

  // Desktop (lg+): Full bar always visible in layout flow
  if (isXlOrLarger) {
    return (
      <Motion
        key={'application-bar-stretch'}
        type={'stretch'}
        value={APPLICATIONBAR_WIDTH}
        ease={EasingValue.Default}
        animate={isApplicationBarOpen}
        initial={{ width: 0 }}
        style={{ position: 'relative', zIndex: 5, minWidth: APPLICATIONBAR_WIDTH }}
      >
        <Stack
          direction={'row'}
          sx={(theme) => ({
            height: '100%',
            position: 'fixed',
            right: 0,
            width: 0,
            background: theme.palette.background.paper,
            transition: 'width 0.1s ease-in-out',
          })}
        >
          <Motion
            key={'application-bar-slide'}
            type={'slide'}
            value={isApplicationBarOpen ? APPLICATIONBAR_WIDTH : 0}
            direction={'left'}
            ease={EasingValue.Default}
            animate={isApplicationBarOpen}
            initial={{ x: '0px' }}
          >
            <Stack
              direction={'row'}
              sx={(theme) => ({
                position: 'relative',
                height: '100%',
                width: '100%',
                minWidth: APPLICATIONBAR_WIDTH,
                maxWidth: APPLICATIONBAR_WIDTH,
                backgroundColor: theme.palette.background.paper,
                borderLeft: '1px solid',
                borderColor: theme.palette.grey[300],
              })}
            >
              {contentPanel}
              {tabStrip}
            </Stack>
          </Motion>
        </Stack>
      </Motion>
    );
  }

  // Tablet (md to lg): Tab strip always visible fixed on right; content panel slides in as overlay
  if (isTablet) {
    return (
      <>
        {backdrop}

        {/* Content panel — slides in from the right as an overlay */}
        <Motion
          key={'application-bar-content-stretch'}
          type={'stretch'}
          value={CONTENT_PANEL_WIDTH}
          ease={EasingValue.Default}
          animate={isApplicationBarOpen}
          initial={{ width: 0 }}
          style={{
            position: 'fixed',
            zIndex: 5,
            minWidth: isApplicationBarOpen ? CONTENT_PANEL_WIDTH : 0,
          }}
        >
          <Stack
            direction={'row'}
            sx={(theme) => ({
              height: '100%',
              position: 'fixed',
              right: TAB_STRIP_WIDTH,
              width: 0,
              background: theme.palette.background.paper,
              transition: 'width 0.1s ease-in-out',
            })}
          >
            <Motion
              key={'application-bar-content-slide'}
              type={'slide'}
              value={isApplicationBarOpen ? CONTENT_PANEL_WIDTH : 0}
              direction={'left'}
              ease={EasingValue.Default}
              animate={isApplicationBarOpen}
              initial={{ x: '0px' }}
            >
              <Stack
                direction={'row'}
                sx={(theme) => ({
                  marginLeft: 'auto',
                  position: 'relative',
                  height: '100%',
                  width: '100%',
                  minWidth: CONTENT_PANEL_WIDTH,
                  maxWidth: CONTENT_PANEL_WIDTH,
                  backgroundColor: theme.palette.background.paper,
                  borderLeft: '1px solid',
                  borderColor: theme.palette.grey[300],
                })}
              >
                {contentPanel}
              </Stack>
            </Motion>
          </Stack>
        </Motion>

        {/* Grey tab strip — stretches in with entrance animation, always visible after */}
        <Motion
          key={'application-bar-tab-stretch'}
          type={'stretch'}
          value={TAB_STRIP_WIDTH}
          ease={EasingValue.Default}
          animate={true}
          initial={{ width: 0 }}
          style={{ position: 'relative', zIndex: 6, minWidth: TAB_STRIP_WIDTH }}
        >
          <Stack
            direction={'row'}
            sx={{
              height: '100%',
              position: 'fixed',
              right: 0,
              width: TAB_STRIP_WIDTH,
            }}
          >
            {tabStrip}
          </Stack>
        </Motion>
      </>
    );
  }

  // Mobile (below md): Fully hidden, opens as full-width overlay
  return (
    <>
      {backdrop}

      {/* Full ApplicationBar — slides in from the right */}
      <Motion
        key={'application-bar-stretch'}
        type={'stretch'}
        value={APPLICATIONBAR_WIDTH}
        ease={EasingValue.Default}
        animate={isApplicationBarOpen}
        initial={{ width: 0 }}
        style={{ position: 'fixed', zIndex: 5, minWidth: isApplicationBarOpen ? APPLICATIONBAR_WIDTH : 0 }}
      >
        <Stack
          direction={'row'}
          sx={(theme) => ({
            height: '100%',
            position: 'fixed',
            right: 0,
            width: 0,
            background: theme.palette.background.paper,
            transition: 'width 0.1s ease-in-out',
          })}
        >
          <Motion
            key={'application-bar-slide'}
            type={'slide'}
            value={isApplicationBarOpen ? APPLICATIONBAR_WIDTH : 0}
            direction={'left'}
            ease={EasingValue.Default}
            animate={isApplicationBarOpen}
            initial={{ x: '0px' }}
          >
            <Stack
              direction={'row'}
              sx={(theme) => ({
                marginLeft: 'auto',
                position: 'relative',
                height: '100%',
                width: '100%',
                minWidth: APPLICATIONBAR_WIDTH,
                maxWidth: APPLICATIONBAR_WIDTH,
                backgroundColor: theme.palette.background.paper,
                borderLeft: '1px solid',
                borderColor: theme.palette.grey[300],
              })}
            >
              {contentPanel}
              {tabStrip}
            </Stack>
          </Motion>
        </Stack>
      </Motion>
    </>
  );
};
