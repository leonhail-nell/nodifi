import { EnablementApplicationStatusStage, EnablementApplicationType, PageTitle } from '@/components';
import { useApplication } from '@/hooks';
import { ArrowDropDown, DescriptionOutlined, PrintOutlined, SwapHoriz } from '@mui/icons-material';
import { ListItemIcon, ListItemText, Menu, MenuItem, Stack } from '@mui/material';
import { ComponentProps, MouseEvent, ReactElement, useCallback, useMemo, useState } from 'react';

export interface EnablementHeaderProps extends ComponentProps<typeof Stack> {
  guid: string;
  onEditStatus: () => void;
  onSubmitToLender: () => void;
  onEditApplication: () => void;
  onSendDocuments: () => void;
  onPrintApplication: () => void;
  onChangeApplicationType: () => void;
}

export const EnablementHeader = ({
  guid,
  onEditStatus,
  onSubmitToLender,
  onEditApplication,
  onSendDocuments,
  onPrintApplication,
  onChangeApplicationType,
  ...rest
}: EnablementHeaderProps): ReactElement => {
  const [anchorEl, setAnchorEl] = useState<HTMLElement | null>(null);

  const { data: applicationData } = useApplication(guid);

  const handleOpenMenu = useCallback((e: MouseEvent<HTMLElement>) => {
    e.stopPropagation();
    setAnchorEl(e.currentTarget);
  }, []);

  const handleClose = useCallback((e: MouseEvent<HTMLElement>) => {
    e.stopPropagation();
    setAnchorEl(null);
  }, []);

  const applicationActionsMap = useMemo(
    () => [
      {
        label: 'Submit To Lender',
        onClick: onSubmitToLender,
        disabled: true,
      },
      {
        label: 'Edit Application',
        onClick: onEditApplication,
      },
      {
        label: 'More',
        endIcon: ArrowDropDown,
        onClick: (e?: MouseEvent<HTMLElement>) => e && handleOpenMenu(e),
      },
    ],
    [handleOpenMenu, onSubmitToLender, onEditApplication]
  );

  return (
    <Stack {...rest}>
      <PageTitle
        title={applicationData?.name}
        subtitle={
          applicationData?.applicationType && (
            <EnablementApplicationType applicationType={applicationData.applicationType} />
          )
        }
        actions={applicationActionsMap}
        subaction={
          applicationData?.status &&
          applicationData?.stage && (
            <EnablementApplicationStatusStage
              status={applicationData.status}
              stage={applicationData.stage}
              onClick={onEditStatus}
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
        <MenuItem onClick={onSendDocuments}>
          <ListItemIcon>
            <DescriptionOutlined />
          </ListItemIcon>
          <ListItemText>Send Documents</ListItemText>
        </MenuItem>
        <MenuItem onClick={onPrintApplication} divider>
          <ListItemIcon>
            <PrintOutlined />
          </ListItemIcon>
          <ListItemText>Print Application</ListItemText>
        </MenuItem>
        <MenuItem onClick={onChangeApplicationType}>
          <ListItemIcon>
            <SwapHoriz />
          </ListItemIcon>
          <ListItemText>Change Application Type</ListItemText>
        </MenuItem>
      </Menu>
    </Stack>
  );
};
