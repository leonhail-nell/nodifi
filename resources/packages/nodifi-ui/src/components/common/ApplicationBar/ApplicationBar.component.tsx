import CampaignOutlined from '@mui/icons-material/CampaignOutlined';
import ContactsOutlined from '@mui/icons-material/ContactsOutlined';
import EventNoteOutlined from '@mui/icons-material/EventNoteOutlined';
import FactCheckOutlined from '@mui/icons-material/FactCheckOutlined';
import PersonAddAltOutlined from '@mui/icons-material/PersonAddAltOutlined';
import SmsOutlined from '@mui/icons-material/SmsOutlined';
import TaskOutlined from '@mui/icons-material/TaskOutlined';
import { Box, Button, Stack, useMediaQuery } from '@mui/material';
import { nodifiPortalPaths as paths } from '@nodifi/paths/apps/nodifi-portal.paths';
import { TypeOfEnumsApplicationsApplicationFormType } from '@nodifi/types';
import { useLayoutEffect, useMemo, useState } from 'react';
import { useBlocker, useNavigate, useParams } from 'react-router-dom';
import { EasingValue } from '../../../constants';
import { useApplication, useRouteHandle } from '../../../hooks';
import { useLayoutProvider } from '../../../providers';
import { Motion } from '../Motion';
import { ActionsContent } from './ActionsContent.component';
import { ApplicationAssignedTo } from './ApplicationAssignedTo.component';
import { ApplicationBarTab } from './ApplicationBarTab.component';
import { ApplicationStageAndStatus } from './ApplicationStageAndStatus.component';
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
  const { application } = useParams();
  const {
    applicationBarControl: { isApplicationBarOpen, handleOpenApplicationBar },
  } = useLayoutProvider();
  const { context } = useRouteHandle();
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
      ],
      [paths.individuals.path]: [applicationBarTabs.actions],
      [paths.organisations.path]: [applicationBarTabs.actions, applicationBarTabs.scratch],
      [paths.groups.path]: [applicationBarTabs.scratch],
    }),
    [applicationData?.applicationFormType]
  );

  const applicationBarContent = useMemo(() => {
    switch (currentTab) {
      case applicationBarTabs.contacts.id:
        return <ContactsContent />;
      case applicationBarTabs.actions.id:
        return <ActionsContent />;
      case applicationBarTabs.introducer.id:
        return <IntroducerContent />;
      case applicationBarTabs.marketing.id:
        return <MarketingContent />;
      case applicationBarTabs.todo.id:
        return <ToDoContent />;
      case applicationBarTabs.scratch.id:
        return <ScratchContent />;
      case applicationBarTabs.sms.id:
        return <SMSContent />;
      default:
        return null;
    }
  }, [currentTab]);

  const applicationContext: TypeOfEnumsApplicationsApplicationFormType = useMemo(
    () => applicationData?.applicationFormType || 'individual',
    [applicationData]
  );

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
              <Stack p={2} flexGrow={1} height={'100%'} overflow={'auto'}>
                <Stack
                  alignContent={'center'}
                  justifyContent={'center'}
                  gap={1}
                  sx={{ position: 'sticky', top: 0, backgroundColor: 'white', zIndex: 1 }}
                  mb={2}
                >
                  <ApplicationAssignedTo />
                  <ApplicationStageAndStatus />
                  <Box>
                    <Button
                      variant={'light'}
                      onClick={() =>
                        navigate(paths.applications.application[applicationContext].href(applicationData?.guid || ''))
                      }
                      sx={{ color: (theme) => theme.palette.primary.main, width: '100%' }}
                      disabled={applicationData?.applicationUserContext?.isEditApplicationDisabled}
                    >
                      Edit Application
                    </Button>
                  </Box>
                </Stack>

                {applicationBarContent}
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
