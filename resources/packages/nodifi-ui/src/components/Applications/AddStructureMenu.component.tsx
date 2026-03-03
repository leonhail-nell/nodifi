import Add from '@mui/icons-material/Add';
import { Button, Menu, MenuItem, Stack } from '@mui/material';
import { useCallback } from 'react';
import { Modal } from '../../constants';
import { useCurrentUser, useMenu, useModal } from '../../hooks';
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
  const [openIndividualDrawer, closeIndividualDrawer, isIndividualDrawerOpen] = useModal(
    Modal.AddStructureIndividualDrawer
  );
  const [openOrganisationDrawer, closeOrganisationDrawer, isOrganisationDrawerOpen] = useModal(
    Modal.AddStructureOrganisationDrawer
  );

  const handleIndividualClick = useCallback(() => {
    handleClose();
    openIndividualDrawer();
  }, [handleClose, openIndividualDrawer]);

  const handleOrganisationClick = useCallback(() => {
    handleClose();
    openOrganisationDrawer();
  }, [handleClose, openOrganisationDrawer]);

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
        onClose={closeIndividualDrawer}
        application={application}
        onSuccess={closeIndividualDrawer}
        canAccessCrm={isNewCrm}
      />

      <AddBusinessToEntityStructureDrawerContainer
        partKindId={partKindId}
        open={isOrganisationDrawerOpen}
        onClose={closeOrganisationDrawer}
        application={application}
        onSuccess={closeOrganisationDrawer}
        canAccessCrm={isNewCrm}
      />
    </>
  );
};
