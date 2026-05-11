import { useState } from 'react';
import { useForm } from 'react-hook-form';
import { Link, useNavigate } from 'react-router-dom';
import { useAuth } from '../contexts/AuthContext';
import { apiClient } from '../services/api';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Card, CardHeader, CardTitle, CardContent, CardFooter } from '@/components/ui/card';
import { Loader2, UserPlus, User, Lock, Shield } from 'lucide-react';
import { toast } from 'sonner';

interface RegisterResult {
  token: string;
  user: { id: number; username: string };
}

const RegisterPage = () => {
  const { register, handleSubmit, watch, formState: { errors } } = useForm();
  const { login } = useAuth();
  const navigate = useNavigate();
  const [loading, setLoading] = useState(false);

  const onSubmit = async (data: any) => {
    setLoading(true);
    try {
      const result = await apiClient.post<RegisterResult>('/auth/register', {
        username: data.username,
        password: data.password
      }, undefined, '注册失败');
      login(result.token, result.user);
      toast.success('注册成功！已为您自动登录');
      navigate('/');
    } catch (error: any) {
      toast.error(error?.message || '注册失败，请重试');
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="flex-1 bg-gradient-to-br from-slate-50 via-blue-50/30 to-indigo-50/40 flex items-center justify-center p-4">
      <div className="w-full max-w-md">
        {/* Logo/Title Section */}
        <div className="text-center mb-8">
          <div className="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 shadow-lg mb-4">
            <UserPlus className="w-8 h-8 text-white" />
          </div>
          <h1 className="text-3xl font-bold bg-gradient-to-r from-slate-900 via-indigo-900 to-purple-900 bg-clip-text text-transparent mb-2">
            创建账号
          </h1>
          <p className="text-slate-600">加入我们，开始您的旅程</p>
        </div>

        {/* Register Card */}
        <Card className="border-0 shadow-2xl bg-white/80 backdrop-blur-sm rounded-2xl overflow-hidden">
          <div className="bg-gradient-to-r from-indigo-500/10 via-purple-500/10 to-pink-500/10 p-1">
            <CardHeader className="bg-white/50 pb-4">
              <CardTitle className="text-xl font-semibold text-slate-800 text-center">注册新账户</CardTitle>
            </CardHeader>
            <CardContent className="bg-white/50 pt-4">
              <form onSubmit={handleSubmit(onSubmit)} className="space-y-5">
                <div className="space-y-2">
                  <label 
                    className="text-sm font-medium text-slate-700 flex items-center gap-2" 
                    htmlFor="username"
                  >
                    <User className="w-4 h-4" />
                    用户名
                  </label>
                  <Input
                    id="username"
                    {...register('username', { 
                      required: '请输入用户名',
                      minLength: { value: 3, message: '用户名至少需要 3 个字符' }
                    })}
                    placeholder="设置您的用户名（3-20字符）"
                    className="h-11 bg-white/80 border-slate-200 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400/20 transition-all rounded-xl"
                    disabled={loading}
                  />
                  {errors.username && (
                    <p className="text-xs text-red-500 flex items-center gap-1 mt-1">
                      {String(errors.username.message)}
                    </p>
                  )}
                </div>
                
                <div className="space-y-2">
                  <label 
                    className="text-sm font-medium text-slate-700 flex items-center gap-2" 
                    htmlFor="password"
                  >
                    <Lock className="w-4 h-4" />
                    密码
                  </label>
                  <Input
                    id="password"
                    type="password"
                    {...register('password', { 
                      required: '请输入密码',
                      minLength: { value: 6, message: '密码至少需要 6 个字符' }
                    })}
                    placeholder="设置您的密码（至少6字符）"
                    className="h-11 bg-white/80 border-slate-200 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400/20 transition-all rounded-xl"
                    disabled={loading}
                  />
                  {errors.password && (
                    <p className="text-xs text-red-500 flex items-center gap-1 mt-1">
                      {String(errors.password.message)}
                    </p>
                  )}
                </div>

                <div className="space-y-2">
                  <label 
                    className="text-sm font-medium text-slate-700 flex items-center gap-2" 
                    htmlFor="confirmPassword"
                  >
                    <Shield className="w-4 h-4" />
                    确认密码
                  </label>
                  <Input
                    id="confirmPassword"
                    type="password"
                    {...register('confirmPassword', { 
                      validate: (val: string) => {
                        if (watch('password') != val) {
                          return "两次输入的密码不一致";
                        }
                      }
                    })}
                    placeholder="请再次输入密码"
                    className="h-11 bg-white/80 border-slate-200 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-400/20 transition-all rounded-xl"
                    disabled={loading}
                  />
                  {errors.confirmPassword && (
                    <p className="text-xs text-red-500 flex items-center gap-1 mt-1">
                      {String(errors.confirmPassword.message)}
                    </p>
                  )}
                </div>

                <Button 
                  type="submit" 
                  className="w-full h-11 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white shadow-lg hover:shadow-xl transition-all rounded-xl font-medium"
                  disabled={loading}
                >
                  {loading ? (
                    <span className="flex items-center justify-center">
                      <Loader2 className="mr-2 h-4 w-4 animate-spin" />
                      注册中...
                    </span>
                  ) : (
                    <span className="flex items-center justify-center">
                      <UserPlus className="mr-2 h-4 w-4" />
                      注 册
                    </span>
                  )}
                </Button>
              </form>
            </CardContent>
            <CardFooter className="justify-center bg-white/50 pt-4 pb-6">
              <p className="text-sm text-slate-600">
                已有账号?{' '}
                <Link 
                  to="/login" 
                  className="text-indigo-600 hover:text-indigo-700 font-medium hover:underline transition-colors"
                >
                  立即登录
                </Link>
              </p>
            </CardFooter>
          </div>
        </Card>

        {/* Decorative Elements */}
        <div className="mt-8 text-center">
          <p className="text-xs text-slate-500">
            注册即表示您同意我们的服务条款和隐私政策
          </p>
        </div>
      </div>
    </div>
  );
};

export default RegisterPage;
