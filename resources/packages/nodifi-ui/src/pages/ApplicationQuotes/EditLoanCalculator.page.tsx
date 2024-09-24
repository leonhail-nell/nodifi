import { NavigationBack, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';
import { Button, ButtonGroup, ListItemText, Menu, MenuItem, Stack } from '@mui/material';
import { ArrowDropDownIcon } from '@mui/x-date-pickers';
import { MouseEvent, useCallback, useState } from 'react';

export const EditLoanCalculator = () => {
  const [anchorEl, setAnchorEl] = useState<null | HTMLElement>(null);

  const handleOpenMenu = useCallback(
    (e: MouseEvent<HTMLElement>) => {
      setAnchorEl(e.currentTarget);
    },
    [setAnchorEl]
  );

  const handleCloseMenu = useCallback(() => {
    setAnchorEl(null);
  }, [setAnchorEl]);

  const handleExportCsv = useCallback(() => {
    console.log('Export CSV.');
  }, []);

  const handleSetPrimaryPreference = useCallback(() => {
    console.log('Set primary preference.');
  }, []);

  const handleSetSecondaryPreference = useCallback(() => {
    console.log('Set secondary preference.');
  }, []);

  return (
    <>
      <PageContainer sx={{ paddingX: 2 }}>
        <PageHeader>
          <NavigationBack label="Quotes" to=".." />

          <PageTitle
            title="Loan Calculator"
            actions={
              <Stack direction="row" spacing={1}>
                <Button variant="light" onClick={handleExportCsv}>
                  Export CSV
                </Button>
                <ButtonGroup variant="contained" color="primary">
                  <Button onClick={handleSetPrimaryPreference}>Set Primary Preference</Button>
                  <Button size="small" onClick={handleOpenMenu}>
                    <ArrowDropDownIcon />
                  </Button>
                </ButtonGroup>
              </Stack>
            }
          ></PageTitle>
        </PageHeader>
        <PageContent>
          <>{/* TODO: integrate calculator */}</>
        </PageContent>
      </PageContainer>

      <Menu
        open={Boolean(anchorEl)}
        anchorEl={anchorEl}
        onClose={handleCloseMenu}
        anchorOrigin={{
          vertical: 'bottom',
          horizontal: 'right',
        }}
        transformOrigin={{
          vertical: 'top',
          horizontal: 'right',
        }}
      >
        <MenuItem onClick={handleSetSecondaryPreference}>
          <ListItemText>Set Secondary Preference</ListItemText>
        </MenuItem>
      </Menu>
    </>
  );
};
