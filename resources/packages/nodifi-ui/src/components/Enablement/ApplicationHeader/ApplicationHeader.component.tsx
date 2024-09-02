import { ApplicationStatusStage, ApplicationType, PageTitle } from '@/components';
import { useApplication, usePrintApplication } from '@/hooks';
import { ArrowDropDown, DescriptionOutlined, PrintOutlined, SwapHoriz } from '@mui/icons-material';
import { ListItemIcon, ListItemText, Menu, MenuItem, Stack } from '@mui/material';
import { ComponentProps, MouseEvent, ReactElement, useCallback, useMemo, useState } from 'react';

export interface ApplicationHeaderProps extends ComponentProps<typeof Stack> {
  application?: string;
}

export const ApplicationHeader = ({ application, ...rest }: ApplicationHeaderProps): ReactElement => {
  const [anchorEl, setAnchorEl] = useState<HTMLElement | null>(null);

  const { data: applicationData } = useApplication(application);

  const { mutateAsync: printApplication } = usePrintApplication(application);

  const handleOpenMenu = useCallback((e: MouseEvent<HTMLElement>) => {
    e.stopPropagation();
    setAnchorEl(e.currentTarget);
  }, []);

  const handleClose = useCallback((e: MouseEvent<HTMLElement>) => {
    e.stopPropagation();
    setAnchorEl(null);
  }, []);

  const handleSubmitToLender = useCallback(() => {
    console.log('Handle Submit to Lender');
    return;
  }, []);

  const handleEditApplication = useCallback(() => {
    console.log('Handle Edit Application');
    return;
  }, []);

  const handleEditStatus = useCallback(() => {
    console.log('Handle Edit Status');
    return;
  }, []);

  const handlePrintApplication = useCallback(
    async (e: MouseEvent<HTMLElement>) => {
      const { uri } = await printApplication();

      window.open(uri, '_blank');
      handleClose(e);
    },
    [printApplication, handleClose]
  );

  const handleSendDocuments = useCallback(() => {
    console.log('Handle Send Documents');
    return;
  }, []);

  const handleChangeApplicationType = useCallback(() => {
    console.log('Handle Change Application Type');
    return;
  }, []);

  const applicationActionsMap = useMemo(
    () => [
      {
        label: 'Submit To Lender',
        onClick: handleSubmitToLender,
        disabled: true,
      },
      {
        label: 'Edit Application',
        onClick: handleEditApplication,
      },
      {
        label: 'More',
        endIcon: ArrowDropDown,
        onClick: (e?: MouseEvent<HTMLElement>) => e && handleOpenMenu(e),
      },
    ],
    [handleOpenMenu, handleSubmitToLender, handleEditApplication]
  );

  return (
    <Stack {...rest}>
      <PageTitle
        title={applicationData?.name}
        subtitle={
          applicationData?.applicationType && <ApplicationType applicationType={applicationData.applicationType} />
        }
        actions={applicationActionsMap}
        subaction={
          applicationData?.status &&
          applicationData?.stage && (
            <ApplicationStatusStage
              status={applicationData.status}
              stage={applicationData.stage}
              onClick={handleEditStatus}
            />
          )
        }
      />
      <Menu
        anchorEl={anchorEl}
        open={Boolean(anchorEl)}
        onClose={handleClose}
        slotProps={{
          paper: {
            sx: {
              minWidth: 260,
            },
          },
        }}
      >
        <MenuItem disabled onClick={handleSendDocuments}>
          <ListItemIcon>
            <DescriptionOutlined />
          </ListItemIcon>
          <ListItemText>Send Documents</ListItemText>
        </MenuItem>
        <MenuItem onClick={handlePrintApplication} divider>
          <ListItemIcon>
            <PrintOutlined />
          </ListItemIcon>
          <ListItemText>Print Application</ListItemText>
        </MenuItem>
        <MenuItem onClick={handleChangeApplicationType}>
          <ListItemIcon>
            <SwapHoriz />
          </ListItemIcon>
          <ListItemText>Change Application Type</ListItemText>
        </MenuItem>
      </Menu>
    </Stack>
  );
};
