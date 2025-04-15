import { useEffect } from 'react';
import { Modal } from '../../../constants';
import { useModal } from '../../../hooks';
import { EditLoanDetailsDrawer } from './EditLoanDetailsDrawer.component';

interface EmbeddedLoanDetailsDrawerProps {
  isOpen: boolean;
  onClose: () => void;
  onSave: () => void;
  application: string;
}

export const EmbeddedLoanDetailsDrawer = ({ isOpen, onClose, onSave, application }: EmbeddedLoanDetailsDrawerProps) => {
  const [open, close] = useModal(Modal.EditLoanDetailsDrawer);

  useEffect(() => {
    if (isOpen) {
      open();
    } else {
      close();
    }
  }, [open, close, isOpen]);

  return <EditLoanDetailsDrawer applicationGuid={application} onSave={onSave} onClose={onClose} />;
};
