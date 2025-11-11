import CheckOutlined from '@mui/icons-material/CheckOutlined';
import QuizOutlinedIcon from '@mui/icons-material/QuizOutlined';
import RuleOutlinedIcon from '@mui/icons-material/RuleOutlined';
import SendOutlinedIcon from '@mui/icons-material/SendOutlined';
import WarningAmber from '@mui/icons-material/WarningAmber';
import { TabContext, TabList } from '@mui/lab';
import { Box, Divider, Stack, Tab, Typography } from '@mui/material';
import { EnablementDirectIntegrationsEnumsDirectIntegrationStepStatus } from '@nodifi/types';
import { useEffect, useMemo, useState } from 'react';
import { Link, useLocation, useParams } from 'react-router-dom';
import { Logo } from '../../../components';
import { LenderLogosFromSlug } from '../../../constants';
import { useApplication, useGetCurrentDirectIntegration } from '../../../hooks';

export const DirectIntegrationsSideNavigation = () => {
  const { application } = useParams();
  const { data: applicationData, isSuccess } = useApplication(application);
  const { data: directIntegrationsCurrentData } = useGetCurrentDirectIntegration(application);
  const [tabValue, setTabValue] = useState('');
  const location = useLocation();

  const tabs = useMemo(
    () => [
      {
        label: 'Validation',
        to: './validation',
        value: 'validation',
        icon: RuleOutlinedIcon,
        isValid:
          directIntegrationsCurrentData?.validationStatus ===
          EnablementDirectIntegrationsEnumsDirectIntegrationStepStatus.Valid,
      },
      ...(directIntegrationsCurrentData?.hasLenderSpecifics
        ? [
            {
              label: 'Lender Specific Data',
              to: './lender-specific-data',
              value: 'lender-specific-data',
              icon: QuizOutlinedIcon,
              isValid:
                directIntegrationsCurrentData?.lenderSpecificDataStatus ===
                EnablementDirectIntegrationsEnumsDirectIntegrationStepStatus.Valid,
            },
          ]
        : []),
    ],
    [directIntegrationsCurrentData]
  );

  useEffect(() => {
    if (!tabValue) {
      setTabValue(tabs.find((tab) => location.pathname.includes(tab.value))?.value ?? 'validation');
    }
  }, [setTabValue, tabValue, tabs, location]);

  if (!isSuccess || !tabValue) {
    return null;
  }

  return (
    <Stack spacing={2}>
      <Stack
        width={230}
        sx={{
          position: 'sticky',
          top: 0,
        }}
      >
        <Stack mb={2}>
          <Typography variant="h6" color="text.secondary">
            Lender
          </Typography>
          <Stack direction={'row'}>
            <Logo
              src={
                applicationData.loan?.lender?.slug
                  ? LenderLogosFromSlug[applicationData.loan.lender.slug]
                  : `${import.meta.env.VITE_S3_URL}/img/no-image.png`
              }
              alt={'Primary Lender Logo'}
              maxHeight={42}
              maxWidth={160}
            />
          </Stack>
        </Stack>
        <Divider sx={{ mb: 1 }} />
        <TabContext value={tabValue}>
          <TabList
            onChange={(_, value) => setTabValue(value)}
            sx={{
              width: 230,
              flexShrink: 0,
            }}
            orientation="vertical"
          >
            {tabs.map((tab) => (
              <Tab
                key={tab.value}
                sx={{
                  textTransform: 'none',
                  px: 0,
                  alignItems: 'start',
                }}
                to={tab.to}
                value={tab.value}
                component={Link}
                label={
                  <Stack direction={'row'} spacing={1}>
                    <Box width={21} height={21}>
                      <tab.icon fontSize="small" />
                    </Box>
                    <Typography color="inherit" noWrap textOverflow={'ellipsis'} textAlign={'left'} width={160}>
                      {tab.label}
                    </Typography>
                    <Box width={21} height={21}>
                      {tab.isValid ? (
                        <CheckOutlined fontSize="small" color="success" />
                      ) : (
                        <WarningAmber fontSize="small" color="warning" />
                      )}
                    </Box>
                  </Stack>
                }
              />
            ))}
            <Tab sx={{ borderTop: '1px solid', borderColor: 'divider', p: 0, my: 1 }} disabled />
            <Tab
              sx={{
                textTransform: 'none',
                px: 0,
                alignItems: 'start',
              }}
              to={'./lender-submission'}
              value={'lender-submission'}
              component={Link}
              label={
                <Stack direction={'row'} spacing={1}>
                  <Box width={21} height={21}>
                    <SendOutlinedIcon fontSize="small" />
                  </Box>
                  <Typography color="inherit" noWrap textOverflow={'ellipsis'} textAlign={'left'} width={160}>
                    Lender Submission
                  </Typography>
                  <Box width={21} height={21}>
                    {directIntegrationsCurrentData?.lenderSubmissionStatus ===
                    EnablementDirectIntegrationsEnumsDirectIntegrationStepStatus.Valid ? (
                      <CheckOutlined fontSize="small" color="success" />
                    ) : (
                      <WarningAmber fontSize="small" color="warning" />
                    )}
                  </Box>
                </Stack>
              }
            />
          </TabList>
        </TabContext>
      </Stack>
    </Stack>
  );
};
