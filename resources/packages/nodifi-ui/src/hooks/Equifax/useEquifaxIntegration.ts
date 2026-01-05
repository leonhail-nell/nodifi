import { useCallback, useMemo } from 'react';
import { Modal } from '../../constants';
import { TypeOfModal } from '../../providers/LayoutProvider';
import { useCurrentUser } from '../useCurrentUser';
import { useModal } from '../useModal';

export const useEquifaxIntegration = (modalType: TypeOfModal) => {
  const { data: currentUser } = useCurrentUser();
  const [open] = useModal(modalType);
  const [openEnableEquifax] = useModal(Modal.EquifaxEnableIntegrationModal);

  const hasEquifaxAccess = useMemo(
    () => currentUser?.user?.defaultGroup?.canUseEquifax ?? false,
    [currentUser?.user?.defaultGroup?.canUseEquifax]
  );

  const handleOpenEquifaxDrawer = useCallback(
    () => (hasEquifaxAccess ? open() : openEnableEquifax()),
    [hasEquifaxAccess, open, openEnableEquifax]
  );

  return {
    showEquifaxButton: Boolean(currentUser?.user.features.equifax),
    hasEquifaxAccess,
    handleOpenEquifaxDrawer,
  };
};
