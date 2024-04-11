import { useCurrentUser } from '@/hooks';

type featureAccessType =
  | Array<keyof App.Data.UserSettingData | keyof App.Data.FeatureData>
  | keyof App.Data.UserSettingData
  | keyof App.Data.FeatureData;

export const useFeatureAccess = () => {
  const { data: data } = useCurrentUser();

  const isAccessible = (feature: featureAccessType) => {
    if (typeof feature === 'string') {
      return Boolean(
        data?.user.userSettings?.[feature as unknown as keyof App.Data.UserSettingData] ||
          data?.tenant.features?.[feature as unknown as keyof App.Data.FeatureData]
      );
    }
    return feature.every((f) => {
      return Boolean(
        data?.user.userSettings?.[f as unknown as keyof App.Data.UserSettingData] ||
          data?.tenant.features?.[f as unknown as keyof App.Data.FeatureData]
      );
    });
  };

  return { isAccessible, currentUser: data };
};
