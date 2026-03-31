
# ignore duplicate commands, ignore commands starting with a space
# keep the last 5000 entries
export HISTCONTROL=erasedups
export HISTSIZE=5000

# Add global and "project root level" composer executables to the PATH
export PATH="$HOME/.composer/vendor/bin:$PATH"
export PATH="/var/www/html/vendor/bin:$PATH"

# append to the history instead of overwriting (good for multiple connections)
shopt -s histappend

export PS1="\[\033[01;32m\]\u@\h\[\033[00m\]:\[\033[01;34m\]\w\[\033[00m\]\$\[$(tput sgr0)\] "

alias ls='ls --group-directories-first -al'
alias cp='cp -aiv'
alias grep='grep --color=always'
alias tgz='tar -pczf'

profile(){
   XDEBUG_MODE=profile "$1"
}

cd "${DDEV_DOCROOT}"
