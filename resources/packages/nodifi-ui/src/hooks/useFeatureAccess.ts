import { featureAccessType } from '../types';
import { useCurrentUser } from './useCurrentUser';

export const useFeatureAccess = () => {
  const { data: currentUser } = useCurrentUser();

  const isAccessible = (feature: featureAccessType) => {
    if (typeof feature === 'string') {
      return Boolean(
        currentUser?.user.userSettings?.[feature as unknown as keyof App.Data.UserSettingData] ||
          currentUser?.user.features?.[feature as unknown as keyof App.Data.UserFeatureData] ||
          currentUser?.tenant.features?.[feature as unknown as keyof App.Data.FeatureData]
      );
    }
    return feature.every((f) => {
      return Boolean(
        currentUser?.user.userSettings?.[f as unknown as keyof App.Data.UserSettingData] ||
          currentUser?.user.features?.[f as unknown as keyof App.Data.UserFeatureData] ||
          currentUser?.tenant.features?.[f as unknown as keyof App.Data.FeatureData]
      );
    });
  };

  return { isAccessible, currentUser };
};
