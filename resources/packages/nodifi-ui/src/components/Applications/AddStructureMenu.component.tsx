import Add from '@mui/icons-material/Add';
import { Button, Menu, MenuItem, Stack } from '@mui/material';
import { useCallback, useState } from 'react';
import { useCurrentUser, useMenu } from '../../hooks';
import { EntityStructurePartKind } from '../../types';
import { AddBusinessToEntityStructureDrawerContainer } from './AddBusinessToEntityStructureDrawerContainer.component';
import { AddPersonToEntityStructureDrawerContainer } from './AddPersonToEntityStructureDrawerContainer.component';

type AddStructureMenuProps = {
  label: string;
  application: string;
  partKindId: EntityStructurePartKind;
  disabled?: boolean;
};

export const AddStructureMenu = ({ label, application, partKindId, disabled }: AddStructureMenuProps) => {
  const { isNewCrm } = useCurrentUser();
  const { anchorEl, handleClick, handleClose, open } = useMenu();
  const [isIndividualDrawerOpen, setIndividualDrawerOpen] = useState(false);
  const [isOrganisationDrawerOpen, setOrganisationDrawerOpen] = useState(false);

  const handleIndividualClick = useCallback(() => {
    handleClose();
    setIndividualDrawerOpen(true);
  }, [handleClose]);

  const handleOrganisationClick = useCallback(() => {
    handleClose();
    setOrganisationDrawerOpen(true);
  }, [handleClose]);

  return (
    <>
      <Stack justifyContent={'center'} alignItems={'center'} marginRight={2}>
        <Button variant={'text'} startIcon={<Add />} onClick={handleClick} disabled={disabled}>
          {label}
        </Button>
        <Menu
          anchorEl={anchorEl}
          open={open}
          onClose={handleClose}
          anchorOrigin={{ vertical: 'bottom', horizontal: 'right' }}
          transformOrigin={{ vertical: 'top', horizontal: 'right' }}
        >
          <MenuItem onClick={handleOrganisationClick}>Organisation</MenuItem>
          <MenuItem onClick={handleIndividualClick}>Individual</MenuItem>
        </Menu>
      </Stack>

      <AddPersonToEntityStructureDrawerContainer
        partKindId={partKindId}
        open={isIndividualDrawerOpen}
        onClose={() => setIndividualDrawerOpen(false)}
        application={application}
        onSuccess={() => setIndividualDrawerOpen(false)}
        canAccessCrm={isNewCrm}
      />

      <AddBusinessToEntityStructureDrawerContainer
        partKindId={partKindId}
        open={isOrganisationDrawerOpen}
        onClose={() => setOrganisationDrawerOpen(false)}
        application={application}
        onSuccess={() => setOrganisationDrawerOpen(false)}
        canAccessCrm={isNewCrm}
      />
    </>
  );
};
