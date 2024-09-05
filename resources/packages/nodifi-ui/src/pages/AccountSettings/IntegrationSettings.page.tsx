import { IntegrationTable } from '@/components';
import { AccountSettingsTabValue } from '@/constants';
import { Dispatch, SetStateAction, useEffect } from 'react';
import { useOutletContext } from 'react-router-dom';

export const IntegrationSettingsIndex = () => {
  const [setCurrentTab] = useOutletContext<[Dispatch<SetStateAction<string | false>>]>();

  useEffect(() => {
    setCurrentTab(AccountSettingsTabValue.integrations);
  }, [setCurrentTab]);

  return <IntegrationTable />;
};
