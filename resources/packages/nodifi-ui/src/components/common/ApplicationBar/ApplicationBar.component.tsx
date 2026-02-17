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
import { useCallback, useLayoutEffect, useMemo, useState } from 'react';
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

export const ApplicationBar = () => {
  const { application, individual, organisation, group } = useParams();
  const { isAfx } = usePlatformContext();
  const {
    applicationBarControl: { isApplicationBarOpen, handleOpenApplicationBar },
  } = useLayoutProvider();
  const { context } = useRouteHandle();
  const { isNewCrm } = useCurrentUser();
  const { data: applicationData } = useApplication(application);
  const [currentTab, setCurrentTab] = useState<string>('');
  const isLargeOrLarger = useMediaQuery((theme) => theme.breakpoints.up('lg'));
  const navigate = useNavigate();

  const APPLICATIONBAR_WIDTH = 352;

  const applicationBarTabsByContext = useMemo(
    () => ({
      [paths.applications.path]: [
        ...(applicationData?.applicationFormType === 'individual' ? [applicationBarTabs.contacts] : []),
        applicationBarTabs.actions,
        ...(isNewCrm
          ? [
              ...(applicationData?.introducerDetails ? [applicationBarTabs.introducer] : []),
              applicationBarTabs.todo,
              applicationBarTabs.scratch,
              applicationBarTabs.sms,
            ]
          : []),
      ],
      [paths.individuals.path]: [
        applicationBarTabs.actions,
        applicationBarTabs.marketing,
        applicationBarTabs.scratch,
        applicationBarTabs.sms,
      ],
      [paths.organisations.path]: [applicationBarTabs.actions, applicationBarTabs.scratch],
      [paths.groups.path]: [applicationBarTabs.scratch],
      [paths.deals.path]: [
        ...(applicationData?.applicationFormType === 'individual' ? [applicationBarTabs.contacts] : []),
        applicationBarTabs.actions,
        ...(isNewCrm
          ? [...(applicationData?.introducerDetails ? [applicationBarTabs.introducer] : []), applicationBarTabs.todo]
          : []),
        applicationBarTabs.marketing,
        applicationBarTabs.sms,
      ],
    }),
    [applicationData?.applicationFormType, applicationData?.introducerDetails, isNewCrm]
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

  useBlocker(({ currentLocation, nextLocation }) => {
    if (!isLargeOrLarger && currentLocation.pathname !== nextLocation.pathname) {
      handleOpenApplicationBar(false);
    }

    return false;
  });

  useLayoutEffect(() => {
    if (isLargeOrLarger) {
      handleOpenApplicationBar(true);
    }

    if (context) {
      setCurrentTab(applicationBarTabsByContext[context]?.[0]?.id || '');
    }
  }, [isLargeOrLarger, applicationBarTabsByContext, context, setCurrentTab, handleOpenApplicationBar]);

  if (!context || !applicationBarTabsByContext[context]) {
    return null;
  }

  return (
    <>
      {!isLargeOrLarger && (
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
              pointerEvents: isApplicationBarOpen ? 'click' : 'none',
              zIndex: 1,
            }}
            onClick={() => handleOpenApplicationBar(false)}
          />
        </Motion>
      )}

      <Motion
        key={'application-bar-stretch'}
        type={'stretch'}
        value={APPLICATIONBAR_WIDTH}
        ease={EasingValue.Default}
        animate={isApplicationBarOpen}
        initial={{ width: 0 }}
        style={{ position: isLargeOrLarger ? 'relative' : 'fixed', zIndex: 5, minWidth: APPLICATIONBAR_WIDTH }}
      >
        <Stack
          direction={'row'}
          sx={{
            height: '100%',
            position: 'fixed',
            right: 0,
            width: 0,
            background: '#fff',
            transition: 'width 0.1s ease-in-out',
          }}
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
                marginLeft: isLargeOrLarger ? 0 : 'auto',
                position: 'relative',
                height: '100%',
                width: '100%',
                minWidth: APPLICATIONBAR_WIDTH,
                backgroundColor: theme.palette.background.paper,
                borderLeft: '1px solid',
                borderColor: theme.palette.grey[300],
              })}
            >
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
                      Edit {t(`${context}.singular`, { ns: 'context' })}
                    </Button>
                  </Box>
                </Stack>

                <Stack flex={1} overflow={'auto'} px={2} pb={10} minHeight={0}>
                  {applicationBarContent}
                </Stack>
              </Stack>

              <Stack
                justifyContent={'flex-start'}
                alignItems={'center'}
                height={'100%'}
                maxWidth={64}
                minWidth={64}
                p={1}
                sx={(theme) => ({
                  background: theme.palette.grey[50],
                  borderLeft: `1px solid ${theme.palette.grey[300]}`,
                })}
              >
                {applicationBarTabsByContext[context].map((tab) => (
                  <ApplicationBarTab
                    key={tab.id}
                    id={tab.id}
                    name={tab.name}
                    icon={tab.icon}
                    currentTab={currentTab}
                    onClick={() => setCurrentTab(tab.id)}
                  />
                ))}
              </Stack>
            </Stack>
          </Motion>
        </Stack>
      </Motion>
    </>
  );
};
